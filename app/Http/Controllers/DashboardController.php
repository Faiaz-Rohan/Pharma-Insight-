<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\MedicalRepresentative;
use App\Models\Territory;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | KPI Cards
        |--------------------------------------------------------------------------
        */

        $products = Product::count();

        $mrs = MedicalRepresentative::count();

        $territories = Territory::count();

        $inventory = Inventory::count();

        $lowStock = Inventory::where('current_stock', '<=', 10)->count();

        $expired = Inventory::whereDate('expiry_date', '<', today())->count();

        $totalSales = Sale::count();

        $todaySales = Sale::whereDate('sale_date', today())->count();

        $totalRevenue = Sale::sum('grand_total');

        $monthlyRevenue = Sale::whereMonth('sale_date', now()->month)
            ->sum('grand_total');

        $averageOrderValue = $totalSales > 0
            ? $totalRevenue / $totalSales
            : 0;

        $totalCustomers = Customer::count();

        $pendingPayments = Sale::where('payment_status', 'Pending')->count();

        $nearExpiry = Inventory::whereDate(
                'expiry_date',
                '<=',
                now()->addDays(30)
            )
            ->whereDate('expiry_date', '>=', today())
            ->count();

        $inventoryUnits = Inventory::sum('current_stock');


        /*
        |--------------------------------------------------------------------------
        | Recent Sales
        |--------------------------------------------------------------------------
        */

        $recentSales = Sale::latest()
            ->take(5)
            ->get();



        /*
        |--------------------------------------------------------------------------
        | Top Selling Products
        |--------------------------------------------------------------------------
        */

        $topProducts = SaleItem::select(
                'products.product_name',
                DB::raw('SUM(quantity) as sold')
            )
            ->join(
                'products',
                'sale_items.product_id',
                '=',
                'products.id'
            )
            ->groupBy('products.product_name')
            ->orderByDesc('sold')
            ->take(5)
            ->get();



        /*
        |--------------------------------------------------------------------------
        | Best Medical Representative
        |--------------------------------------------------------------------------
        */

        $bestMR = Sale::select(
                'medical_representatives.name',
                DB::raw('SUM(grand_total) as total_sales')
            )
            ->join(
                'medical_representatives',
                'sales.medical_representative_id',
                '=',
                'medical_representatives.id'
            )
            ->groupBy('medical_representatives.name')
            ->orderByDesc('total_sales')
            ->first();



        /*
        |--------------------------------------------------------------------------
        | Low Stock Products
        |--------------------------------------------------------------------------
        */

        $lowStockProducts = Inventory::with('product')
            ->where('current_stock', '<=', 10)
            ->orderBy('current_stock', 'asc')
            ->take(5)
            ->get();

        $topSellers = Sale::select(
                'medical_representatives.name as mr_name',
                DB::raw('SUM(grand_total) as total_sales')
            )
            ->join(
                'medical_representatives',
                'sales.medical_representative_id',
                '=',
                'medical_representatives.id'
            )
            ->groupBy('medical_representatives.name')
            ->orderByDesc('total_sales')
            ->take(5)
            ->get();



        return view('dashboard', compact(

            'products',
            'mrs',
            'territories',
            'inventory',
            'lowStock',
            'expired',

            'totalSales',
            'todaySales',
            'totalRevenue',
            'monthlyRevenue',
            'averageOrderValue',
            'totalCustomers',
            'pendingPayments',
            'nearExpiry',
            'inventoryUnits',
            'inventory',
            'lowStock',
            'expired',

            'recentSales',

            'topProducts',

            'bestMR',

            'lowStockProducts',
            'topSellers'

        ));
    }
}