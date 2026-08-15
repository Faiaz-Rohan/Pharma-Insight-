<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Traits\HasPagination;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    use HasPagination;

    public function index(Request $request): View
    {
        $today = Carbon::today();
        $nearExpiryDate = $today->copy()->addDays(90);

        $lowStockCondition = "
            inventory.current_stock <= COALESCE(
                NULLIF(
                    (
                        SELECT products.reorder_level
                        FROM products
                        WHERE products.id = inventory.product_id
                        LIMIT 1
                    ),
                    0
                ),
                10
            )
        ";

        $inventories = Inventory::query()
            ->with('product.category');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $inventories->where(function ($query) use ($search) {
                $query
                    ->where('batch_no', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery
                            ->where('product_name', 'like', "%{$search}%")
                            ->orWhere('product_code', 'like', "%{$search}%")
                            ->orWhere('generic_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('category_id')) {
            $inventories->whereHas(
                'product',
                fn ($query) => $query->where(
                    'category_id',
                    (int) $request->input('category_id')
                )
            );
        }

        if ($request->filled('stock_status')) {
            match ($request->input('stock_status')) {
                'out_of_stock' => $inventories
                    ->where('current_stock', '<=', 0),

                'low_stock' => $inventories
                    ->where('current_stock', '>', 0)
                    ->whereRaw($lowStockCondition),

                'in_stock' => $inventories
                    ->where('current_stock', '>', 0)
                    ->whereRaw("NOT ({$lowStockCondition})"),

                default => null,
            };
        }

        if ($request->filled('expiry_status')) {
            match ($request->input('expiry_status')) {
                'expired' => $inventories
                    ->whereDate('expiry_date', '<', $today->toDateString()),

                'near_expiry' => $inventories
                    ->whereDate('expiry_date', '>=', $today->toDateString())
                    ->whereDate(
                        'expiry_date',
                        '<=',
                        $nearExpiryDate->toDateString()
                    ),

                'valid' => $inventories
                    ->whereDate(
                        'expiry_date',
                        '>',
                        $nearExpiryDate->toDateString()
                    ),

                default => null,
            };
        }

        match ($request->input('sort', 'latest')) {
            'oldest' => $inventories->oldest('id'),
            'stock_high' => $inventories->orderByDesc('current_stock'),
            'stock_low' => $inventories->orderBy('current_stock'),
            'expiry_soon' => $inventories->orderBy('expiry_date'),
            default => $inventories->latest('id'),
        };

        $statisticsQuery = Inventory::query()
            ->join(
                'products',
                'products.id',
                '=',
                'inventory.product_id'
            )
            ->whereNull('products.deleted_at');

        $totalInventoryBatches = (clone $statisticsQuery)->count();

        $totalStockUnits = (clone $statisticsQuery)
            ->sum('inventory.current_stock');

        $productsInInventory = (clone $statisticsQuery)
            ->distinct()
            ->count('inventory.product_id');

        $lowStockBatches = (clone $statisticsQuery)
            ->where('inventory.current_stock', '>', 0)
            ->whereRaw("
                inventory.current_stock <=
                CASE
                    WHEN products.reorder_level > 0
                        THEN products.reorder_level
                    ELSE 10
                END
            ")
            ->count();

        $inStockBatches = (clone $statisticsQuery)
            ->where('inventory.current_stock', '>', 0)
            ->whereRaw("
                inventory.current_stock >
                CASE
                    WHEN products.reorder_level > 0
                        THEN products.reorder_level
                    ELSE 10
                END
            ")
            ->count();

        $outOfStockBatches = (clone $statisticsQuery)
            ->where('inventory.current_stock', '<=', 0)
            ->count();

        $expiredBatches = (clone $statisticsQuery)
            ->where('inventory.current_stock', '>', 0)
            ->whereDate(
                'inventory.expiry_date',
                '<',
                $today->toDateString()
            )
            ->count();

        $nearExpiryBatches = (clone $statisticsQuery)
            ->where('inventory.current_stock', '>', 0)
            ->whereDate(
                'inventory.expiry_date',
                '>=',
                $today->toDateString()
            )
            ->whereDate(
                'inventory.expiry_date',
                '<=',
                $nearExpiryDate->toDateString()
            )
            ->count();

        $categories = Category::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        $inventories = $this->paginateData(
            $inventories,
            $request
        );

        $inventories->appends($request->query());

        return view(
            'inventory.index',
            compact(
                'inventories',
                'categories',
                'totalInventoryBatches',
                'totalStockUnits',
                'productsInInventory',
                'inStockBatches',
                'lowStockBatches',
                'outOfStockBatches',
                'expiredBatches',
                'nearExpiryBatches'
            )
        );
    }

    public function create(): View
    {
        $products = Product::query()
            ->where('status', 1)
            ->orderBy('product_name')
            ->get();

        return view(
            'inventory.create',
            compact('products')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'current_stock' => [
                'required',
                'integer',
                'min:0',
            ],
            'batch_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('inventory', 'batch_no')
                    ->where(
                        fn ($query) => $query->where(
                            'product_id',
                            $request->input('product_id')
                        )
                    ),
            ],
            'expiry_date' => [
                'required',
                'date',
            ],
        ]);

        Inventory::create($validated);

        return redirect()
            ->route('inventory.index')
            ->with(
                'success',
                'Inventory batch added successfully.'
            );
    }

    public function edit(Inventory $inventory): View
    {
        $products = Product::query()
            ->where('status', 1)
            ->orderBy('product_name')
            ->get();

        return view(
            'inventory.edit',
            compact('inventory', 'products')
        );
    }

    public function update(
        Request $request,
        Inventory $inventory
    ): RedirectResponse {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'current_stock' => [
                'required',
                'integer',
                'min:0',
            ],
            'batch_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('inventory', 'batch_no')
                    ->where(
                        fn ($query) => $query->where(
                            'product_id',
                            $request->input('product_id')
                        )
                    )
                    ->ignore($inventory->id),
            ],
            'expiry_date' => [
                'required',
                'date',
            ],
        ]);

        $inventory->update($validated);

        return redirect()
            ->route('inventory.index')
            ->with(
                'success',
                'Inventory batch updated successfully.'
            );
    }

    public function destroy(
        Inventory $inventory
    ): RedirectResponse {
        if ($inventory->current_stock > 0) {
            return redirect()
                ->route('inventory.index')
                ->with(
                    'error',
                    'This batch still has stock. Set stock to zero before deleting it.'
                );
        }

        $inventory->delete();

        return redirect()
            ->route('inventory.index')
            ->with(
                'success',
                'Empty inventory batch deleted successfully.'
            );
    }
}