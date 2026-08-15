<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\MedicalRepresentative;
use App\Models\Sale;
use App\Models\Territory;
use Illuminate\Http\Request;

use App\Models\Category;
class ReportController extends Controller
{
    public function index()
    {
        $totalSales = Sale::count();

    $totalProducts = Product::count();

    $lowStock = Inventory::where('current_stock', '<=', 10)->count();

    $expiredProducts = Inventory::whereDate('expiry_date', '<', now())->count();

    return view(
        'reports.index',
        compact(
            'totalSales',
            'totalProducts',
            'lowStock',
            'expiredProducts'
        )
    );
    }

    public function sales(Request $request)
    {
           $sales = Sale::with([
        'medicalRepresentative',
        'territory'
    ]);

    if ($request->from_date && $request->to_date) {

        $sales->whereBetween('sale_date', [
            $request->from_date,
            $request->to_date
        ]);

    }

    if ($request->payment_status) {

        $sales->where(
            'payment_status',
            $request->payment_status
        );

    }

    if ($request->territory_id) {

        $sales->where(
            'territory_id',
            $request->territory_id
        );

    }

    if ($request->mr_id) {

        $sales->where(
            'medical_representative_id',
            $request->mr_id
        );

    }

    $sales = $sales->latest()->get();

    $territories = Territory::all();

    $mrs = MedicalRepresentative::all();

    $totalRevenue = $sales->sum('grand_total');

    $totalInvoices = $sales->count();

    $averageSale = $totalInvoices
        ? $totalRevenue / $totalInvoices
        : 0;

    return view(
        'reports.sales',
        compact(
            'sales',
            'territories',
            'mrs',
            'totalRevenue',
            'totalInvoices',
            'averageSale'
        )
    );
    }

   public function inventory(Request $request)
{
    $query = Inventory::with(['product.category']);

    // Search
    if ($request->filled('search')) {

        $query->whereHas('product', function ($q) use ($request) {

            $q->where('product_name', 'like', '%' . $request->search . '%')
              ->orWhere('product_code', 'like', '%' . $request->search . '%');

        });

    }
    // Low Stock Filter
if ($request->filled('stock_status')) {

    if ($request->stock_status == 'low') {

        $query->whereHas('product', function ($q) {

            $q->whereColumn(
                'inventory.current_stock',
                '<=',
                'products.reorder_level'
            );

        });

    }

}

    // Category Filter
    if ($request->filled('category')) {

        $query->whereHas('product', function ($q) use ($request) {

            $q->where('category_id', $request->category);

        });
    }
    


 // Expiry Filter
 if ($request->filled('expiry')) {
    $today = today()->toDateString();

    if ($request->expiry === '30') {
        $query->whereBetween('expiry_date', [
            $today,
            today()->addDays(30)->toDateString(),
        ]);
    } elseif ($request->expiry === '60') {
        $query->whereBetween('expiry_date', [
            $today,
            today()->addDays(60)->toDateString(),
        ]);
    } elseif ($request->expiry === 'expired') {
        $query->whereDate('expiry_date', '<', $today);
    }
}
/*
|--------------------------------------------------------------------------
| Dynamic KPI Cards Based on Current Filters
|--------------------------------------------------------------------------
*/

$totalProducts = (clone $query)
    ->distinct()
    ->count('inventory.product_id');

$totalStock = (clone $query)
    ->sum('inventory.current_stock');

$inventoryValue = (clone $query)
    ->join(
        'products as value_products',
        'inventory.product_id',
        '=',
        'value_products.id'
    )
    ->selectRaw(
        'COALESCE(
            SUM(inventory.current_stock * value_products.unit_price),
            0
        ) AS total'
    )
    ->value('total');

$lowStock = (clone $query)
    ->join(
        'products as low_stock_products',
        'inventory.product_id',
        '=',
        'low_stock_products.id'
    )
    ->whereColumn(
        'inventory.current_stock',
        '<=',
        'low_stock_products.reorder_level'
    )
    ->count('inventory.id');


/*
|--------------------------------------------------------------------------
| Optional Bottom Summary Variables
|--------------------------------------------------------------------------
*/

$filteredProducts = $totalProducts;
$filteredStock = $totalStock;
$filteredInventoryValue = $inventoryValue;

    // Inventory List
    $inventories = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    

    // Category Dropdown
    $categories = Category::orderBy('name')->get();

    return view(
        'reports.inventory',
        compact(
            'inventories',
            'categories',
            'totalProducts',
            'totalStock',
            'inventoryValue',
            'lowStock',
            'filteredProducts',
            'filteredStock',
            'filteredInventoryValue'

        )
    );
}

    public function lowStock()
    {

    }

    public function expired()
    {

    }
 

}