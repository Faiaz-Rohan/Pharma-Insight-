<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreBannerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MedicalRepresentativeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TerritoryController;

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::middleware(
        'role:super-admin,admin,sales-manager,medical-representative,inventory-manager,mis-executive'
    )->group(function () {

        Route::get('/', function () {
            return redirect()->route('dashboard');
        })->name('home');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | Sales
    |--------------------------------------------------------------------------
    */

    Route::middleware(
        'role:super-admin,admin,sales-manager,medical-representative'
    )->group(function () {

        Route::resource('sales', SaleController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Catalogue and Inventory
    |--------------------------------------------------------------------------
    */

    Route::middleware(
        'role:super-admin,admin,sales-manager,inventory-manager'
    )->group(function () {

        Route::resource('products', ProductController::class);

        Route::resource('categories', CategoryController::class);

        Route::resource('inventory', InventoryController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | CRM
    |--------------------------------------------------------------------------
    */

    Route::middleware(
        'role:super-admin,admin,sales-manager'
    )->group(function () {

        Route::resource(
            'medical-representatives',
            MedicalRepresentativeController::class
        );

        Route::resource(
            'territories',
            TerritoryController::class
        );

        Route::resource(
            'customers',
            CustomerController::class
        )->except(['show']);
    });

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::middleware(
        'role:super-admin,admin,mis-executive'
    )
        ->prefix('reports')
        ->name('reports.')
        ->group(function () {

            Route::get('/', [ReportController::class, 'index'])
                ->name('index');

            Route::get('/sales', [ReportController::class, 'sales'])
                ->name('sales');

            Route::get('/inventory', [ReportController::class, 'inventory'])
                ->name('inventory');

            Route::get('/low-stock', [ReportController::class, 'lowStock'])
                ->name('lowStock');

            Route::get('/expired', [ReportController::class, 'expired'])
                ->name('expired');
        });

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});
Route::resource(
    'store-banners',
    StoreBannerController::class
)->except([
    'show',
]);

require __DIR__.'/auth.php';