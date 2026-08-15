<?php

use App\Http\Controllers\Api\StoreCatalogController;
use App\Models\StoreBanner;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;

Route::prefix('store')->group(function () {

    Route::get('/categories', [
        StoreCatalogController::class,
        'categories',
    ])->name('api.store.categories');


    Route::get('/products', [
        StoreCatalogController::class,
        'products',
    ])->name('api.store.products');


    /*
    |--------------------------------------------------------------------------
    | Store Banners
    |--------------------------------------------------------------------------
    */

    Route::get('/banners', function () {

    $now = Carbon::now('Asia/Dhaka')
        ->format('Y-m-d H:i:s');

    $banners = StoreBanner::query()
        ->where('is_active', 1)

        ->where(function ($query) use ($now) {
            $query
                ->whereNull('starts_at')
                ->orWhere(
                    'starts_at',
                    '<=',
                    $now
                );
        })

        ->where(function ($query) use ($now) {
            $query
                ->whereNull('ends_at')
                ->orWhere(
                    'ends_at',
                    '>=',
                    $now
                );
        })

        ->orderBy('sort_order')
        ->orderBy('id')

        ->get()

        ->map(function ($banner) {

            return [
                'id' =>
                    $banner->id,

                'title' =>
                    $banner->title,

                'image_url' =>
                    asset(
                        'storage/'
                        . $banner->image_path
                    ),

                'link_url' =>
                    $banner->link_url,

                'sort_order' =>
                    $banner->sort_order,
            ];
        });

    return response()->json([
        'data' => $banners,
    ]);
})->name('api.store.banners');
    /*
    |--------------------------------------------------------------------------
    | Single Product
    |--------------------------------------------------------------------------
    */

    Route::get('/products/{identifier}', [
        StoreCatalogController::class,
        'show',
    ])->name('api.store.products.show');

});