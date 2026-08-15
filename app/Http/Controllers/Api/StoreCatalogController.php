<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\StoreProductResource;
use App\Models\Product;
use App\Models\StoreCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreCatalogController extends Controller
{
    public function categories(): JsonResponse
    {
        $today = now()->toDateString();

        $categories = StoreCategory::query()
            ->select([
                'id',
                'name',
                'slug',
                'description',
                'icon',
                'image_path',
                'sort_order',
            ])
            ->where('status', true)
            ->withCount([
                'products as online_products_count' =>
                    function (Builder $query) use ($today) {
                        $query
                            ->where('products.status', true)
                            ->where(
                                'products.is_online_visible',
                                true
                            )
                            ->whereExists(
                                function ($inventoryQuery) use ($today) {
                                    $inventoryQuery
                                        ->selectRaw('1')
                                        ->from('inventory')
                                        ->whereColumn(
                                            'inventory.product_id',
                                            'products.id'
                                        )
                                        ->where(
                                            'inventory.current_stock',
                                            '>',
                                            0
                                        )
                                        ->whereDate(
                                            'inventory.expiry_date',
                                            '>=',
                                            $today
                                        );
                                }
                            );
                    },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (StoreCategory $category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'icon' => $category->icon,
                    'image_path' => $category->image_path,
                    'products_count' =>
                        $category->online_products_count,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function products(Request $request)
    {
        $perPage = min(
            max($request->integer('per_page', 12), 1),
            48
        );

        $query = $this->onlineProductsQuery();

        $query->when(
            $request->filled('search'),
            function (Builder $query) use ($request) {
                $search = trim(
                    $request->string('search')->toString()
                );

                $query->where(
                    function (Builder $subQuery) use ($search) {
                        $subQuery
                            ->where(
                                'products.product_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'products.product_code',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'products.generic_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'products.manufacturer',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'products.company',
                                'like',
                                "%{$search}%"
                            );
                    }
                );
            }
        );

        $query->when(
            $request->filled('category'),
            function (Builder $query) use ($request) {
                $categorySlug = $request
                    ->string('category')
                    ->toString();

                $query->whereHas(
                    'storeCategories',
                    function (Builder $categoryQuery) use (
                        $categorySlug
                    ) {
                        $categoryQuery
                            ->where(
                                'store_categories.slug',
                                $categorySlug
                            )
                            ->where(
                                'store_categories.status',
                                true
                            );
                    }
                );
            }
        );

        $query->when(
            $request->boolean('featured'),
            function (Builder $query) {
                $query->where(
                    'products.is_featured',
                    true
                );
            }
        );

        match ($request->string('sort')->toString()) {
            'price_low' => $query->orderBy(
                'products.unit_price'
            ),

            'price_high' => $query->orderByDesc(
                'products.unit_price'
            ),

            'name' => $query->orderBy(
                'products.product_name'
            ),

            default => $query->latest(
                'products.created_at'
            ),
        };

        $products = $query
            ->paginate($perPage)
            ->withQueryString();

        return StoreProductResource::collection($products);
    }

   public function show(string $identifier)
{
    $product = $this->onlineProductsQuery()
        ->where(
            function (Builder $query) use ($identifier) {

                $query->where(
                    'products.slug',
                    $identifier
                );

                $query->orWhere(
                    'products.product_code',
                    $identifier
                );

                if (ctype_digit($identifier)) {
                    $query->orWhere(
                        'products.id',
                        (int) $identifier
                    );
                }
            }
        )
        ->firstOrFail();

    return new StoreProductResource($product);
}

    private function onlineProductsQuery(): Builder
    {
        $stockQuery = DB::table('inventory')
            ->select('product_id')
            ->selectRaw(
                'SUM(current_stock) AS available_stock'
            )
            ->selectRaw(
                'MIN(expiry_date) AS nearest_expiry_date'
            )
            ->where('current_stock', '>', 0)
            ->whereDate(
                'expiry_date',
                '>=',
                now()->toDateString()
            )
            ->groupBy('product_id');

        return Product::query()
            ->select('products.*')
            ->leftJoinSub(
                $stockQuery,
                'online_stock',
                function ($join) {
                    $join->on(
                        'online_stock.product_id',
                        '=',
                        'products.id'
                    );
                }
            )
            ->addSelect(
                DB::raw(
                    'COALESCE(
                        online_stock.available_stock,
                        0
                    ) AS available_stock'
                )
            )
            ->addSelect(
                'online_stock.nearest_expiry_date'
            )
            ->with([
                'storeCategories' =>
                    function ($categoryQuery) {
                        $categoryQuery
                            ->where(
                                'store_categories.status',
                                true
                            )
                            ->orderBy(
                                'store_categories.sort_order'
                            );
                    },
            ])
            ->where(
                'products.status',
                true
            )
            ->where(
                'products.is_online_visible',
                true
            )
            ->whereRaw(
                'COALESCE(
                    online_stock.available_stock,
                    0
                ) > 0'
            );
    }
}