<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display category list.
     */
    public function index(Request $request)
{
    $search = trim(
        (string) $request->input('search', '')
    );

    $status = $request->input('status', '');

    $sort = $request->input('sort', 'latest');

    $perPage = (int) $request->input(
        'per_page',
        10
    );

    if (!in_array(
        $perPage,
        [10, 25, 50, 100],
        true
    )) {
        $perPage = 10;
    }

    $categoriesQuery = Category::query()
        ->withCount('products');

    if ($search !== '') {
        $categoriesQuery->where(
            function ($query) use ($search) {
                $query
                    ->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'description',
                        'like',
                        '%' . $search . '%'
                    );
            }
        );
    }

    if ($status !== '') {
        $categoriesQuery->where(
            'status',
            $status
        );
    }

    switch ($sort) {
        case 'oldest':
            $categoriesQuery->oldest();
            break;

        case 'name_asc':
            $categoriesQuery->orderBy('name');
            break;

        case 'name_desc':
            $categoriesQuery->orderByDesc('name');
            break;

        case 'products_high':
            $categoriesQuery->orderByDesc(
                'products_count'
            );
            break;

        case 'products_low':
            $categoriesQuery->orderBy(
                'products_count'
            );
            break;

        default:
            $categoriesQuery->latest();
            break;
    }

    $categories = $categoriesQuery
        ->paginate($perPage)
        ->withQueryString();

    $totalCategories = Category::count();

    $activeCategories = Category::query()
        ->where('status', 1)
        ->count();

    $inactiveCategories = Category::query()
        ->where('status', 0)
        ->count();

    $assignedProducts = Product::query()
        ->whereNotNull('category_id')
        ->count();

    return view(
        'categories.index',
        compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories',
            'assignedProducts'
        )
    );
}

    /**
     * Show category creation form.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a new category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:categories,name',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'status' => [
                'nullable',
                'in:0,1',
            ],
        ]);

        Category::create([
            'name' => $validated['name'],

            'description' =>
                $validated['description'] ?? null,

            'status' =>
                $validated['status'] ?? 1,
        ]);

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Category added successfully.'
            );
    }

    /**
     * Show category edit form.
     */
    public function edit(Category $category)
    {
        return view(
            'categories.edit',
            compact('category')
        );
    }

    /**
     * Update category information.
     */
    public function update(
        Request $request,
        Category $category
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',

                Rule::unique(
                    'categories',
                    'name'
                )->ignore($category->id),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'status' => [
                'required',
                'in:0,1',
            ],
        ]);

        $category->update([
            'name' => $validated['name'],

            'description' =>
                $validated['description'] ?? null,

            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Category updated successfully.'
            );
    }

    /**
     * Delete category safely.
     */
    public function destroy(Category $category)
    {
        /*
         * Prevent deletion when products
         * are using this category.
         */
        $hasProducts = Product::where(
            'category_id',
            $category->id
        )->exists();

        if ($hasProducts) {
            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'This category is linked to products. Set it inactive instead of deleting it.'
                );
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Category deleted successfully.'
            );
    }
}