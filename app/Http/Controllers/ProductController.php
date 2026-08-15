<?php

namespace App\Http\Controllers;

use App\Traits\HasPagination;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use HasPagination;

    public function index(Request $request)
    {
        $search = trim(
            (string) $request->input('search', '')
        );

        $categoryId =
            $request->input('category_id');

        $status =
            $request->input('status');

        $sort =
            $request->input('sort', 'latest');


        $totalProducts =
            Product::count();

        $activeProducts =
            Product::where('status', 1)
                ->count();

        $inactiveProducts =
            Product::where('status', 0)
                ->count();

        $averagePrice =
            (float) (
                Product::avg('unit_price')
                ?? 0
            );


        $productsQuery =
            Product::query()
                ->with('category')

                ->when(
                    $search !== '',
                    function ($query) use ($search) {

                        $query->where(
                            function ($productQuery) use ($search) {

                                $productQuery
                                    ->where(
                                        'product_name',
                                        'like',
                                        "%{$search}%"
                                    )
                                    ->orWhere(
                                        'product_code',
                                        'like',
                                        "%{$search}%"
                                    )
                                    ->orWhere(
                                        'generic_name',
                                        'like',
                                        "%{$search}%"
                                    )
                                    ->orWhere(
                                        'manufacturer',
                                        'like',
                                        "%{$search}%"
                                    )
                                    ->orWhere(
                                        'strength',
                                        'like',
                                        "%{$search}%"
                                    );
                            }
                        );
                    }
                )

                ->when(
                    $categoryId,
                    function ($query) use ($categoryId) {

                        $query->where(
                            'category_id',
                            $categoryId
                        );
                    }
                )

                ->when(
                    $status !== null
                    && $status !== '',
                    function ($query) use ($status) {

                        $query->where(
                            'status',
                            (int) $status
                        );
                    }
                );


        match ($sort) {

            'oldest' =>
                $productsQuery->oldest(),

            'name_asc' =>
                $productsQuery
                    ->orderBy('product_name'),

            'name_desc' =>
                $productsQuery
                    ->orderByDesc('product_name'),

            'price_high' =>
                $productsQuery
                    ->orderByDesc('unit_price'),

            'price_low' =>
                $productsQuery
                    ->orderBy('unit_price'),

            default =>
                $productsQuery->latest(),
        };


        $products =
            $this->paginateData(
                $productsQuery,
                $request
            );


        $categories =
            Category::query()
                ->orderBy('name')
                ->get();


        return view(
            'products.index',
            compact(
                'products',
                'categories',
                'totalProducts',
                'activeProducts',
                'inactiveProducts',
                'averagePrice'
            )
        );
    }


    public function create()
    {
        $categories =
            Category::query()
                ->where('status', 1)
                ->orderBy('name')
                ->get();

        return view(
            'products.create',
            compact('categories')
        );
    }


    public function store(Request $request)
    {
        $request->validate([

            'category_id' =>
                'required',

            'product_code' =>
                'required|unique:products',

            'product_name' =>
                'required',

            'unit_price' =>
                'required|numeric',

            'reorder_level' =>
                'required|numeric',

            'image' => [
                'nullable',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp,image/avif',
                'max:5120',
            ],

        ]);


        $imagePath = null;


        if ($request->hasFile('image')) {

            $imagePath =
                $request
                    ->file('image')
                    ->store(
                        'store/products',
                        'public'
                    );
        }


        Product::create([

            'category_id' =>
                $request->category_id,

            'product_code' =>
                $request->product_code,

            'product_name' =>
                $request->product_name,

            'generic_name' =>
                $request->generic_name,

            'manufacturer' =>
                $request->manufacturer,

            'dosage_form' =>
                $request->dosage_form,

            'pack_size' =>
                $request->pack_size,

            'strength' =>
                $request->strength,

            'unit_price' =>
                $request->unit_price,

            'reorder_level' =>
                $request->reorder_level,

            'description' =>
                $request->description,

            'image_path' =>
                $imagePath,

            'status' =>
                $request->status ?? 1,

        ]);


        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product Added Successfully'
            );
    }


    public function edit(Product $product)
    {
        $categories =
            Category::query()
                ->where('status', 1)
                ->orderBy('name')
                ->get();

        return view(
            'products.edit',
            compact(
                'product',
                'categories'
            )
        );
    }


    public function update(
        Request $request,
        Product $product
    ) {
        $request->validate([

            'category_id' =>
                'required',

            'product_code' =>
                'required|unique:products,product_code,'
                . $product->id,

            'product_name' =>
                'required',

            'unit_price' =>
                'required|numeric',

            'reorder_level' =>
                'required|numeric',

            'image' => [
                'nullable',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp,image/avif',
                'max:5120',
            ],

        ]);


        $imagePath =
            $product->image_path;


        if ($request->hasFile('image')) {

            if (
                $product->image_path
                && Storage::disk('public')
                    ->exists(
                        $product->image_path
                    )
            ) {
                Storage::disk('public')
                    ->delete(
                        $product->image_path
                    );
            }


            $imagePath =
                $request
                    ->file('image')
                    ->store(
                        'store/products',
                        'public'
                    );
        }


        $product->update([

            'category_id' =>
                $request->category_id,

            'product_code' =>
                $request->product_code,

            'product_name' =>
                $request->product_name,

            'generic_name' =>
                $request->generic_name,

            'manufacturer' =>
                $request->manufacturer,

            'dosage_form' =>
                $request->dosage_form,

            'pack_size' =>
                $request->pack_size,

            'strength' =>
                $request->strength,

            'unit_price' =>
                $request->unit_price,

            'reorder_level' =>
                $request->reorder_level,

            'description' =>
                $request->description,

            'image_path' =>
                $imagePath,

            'status' =>
                $request->status,

        ]);


        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product Updated Successfully.'
            );
    }


    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product Deleted Successfully.'
            );
    }
}