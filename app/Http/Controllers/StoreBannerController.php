<?php

namespace App\Http\Controllers;

use App\Models\StoreBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreBannerController extends Controller
{
    public function index()
    {
        $banners = StoreBanner::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view(
            'store-banners.index',
            compact('banners')
        );
    }


    public function create()
    {
        return view('store-banners.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'image' => [
                'required',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp,image/avif',
                'max:5120',
            ],

            'link_url' => [
                'nullable',
                'string',
                'max:500',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
        ]);

        $imagePath = $request
            ->file('image')
            ->store(
                'store/banners',
                'public'
            );

        StoreBanner::create([
            'title' =>
                $validated['title'],

            'image_path' =>
                $imagePath,

            'link_url' =>
                $validated['link_url']
                ?? null,

            'sort_order' =>
                $validated['sort_order']
                ?? 0,

            'is_active' =>
                $request->boolean('is_active'),

            'starts_at' =>
                $validated['starts_at']
                ?? null,

            'ends_at' =>
                $validated['ends_at']
                ?? null,
        ]);

        return redirect()
            ->route('store-banners.index')
            ->with(
                'success',
                'Banner created successfully.'
            );
    }


    public function edit(StoreBanner $storeBanner)
    {
        return view(
            'store-banners.edit',
            compact('storeBanner')
        );
    }


    public function update(
    Request $request,
    StoreBanner $storeBanner
) {
    $validated = $request->validate([
        'title' => [
            'required',
            'string',
            'max:255',
        ],

        'image' => [
            'nullable',
            'file',
            'mimetypes:image/jpeg,image/png,image/webp,image/avif',
            'max:5120',
        ],

        'link_url' => [
            'nullable',
            'string',
            'max:500',
        ],

        'sort_order' => [
            'nullable',
            'integer',
            'min:0',
        ],

        'is_active' => [
            'nullable',
            'boolean',
        ],

        'starts_at' => [
            'nullable',
            'date',
        ],

        'ends_at' => [
            'nullable',
            'date',
            'after_or_equal:starts_at',
        ],
    ]);

    $imagePath = $storeBanner->image_path;

    if ($request->hasFile('image')) {

        $newImage = $request->file('image');

        if (
            $storeBanner->image_path
            && Storage::disk('public')->exists(
                $storeBanner->image_path
            )
        ) {
            Storage::disk('public')->delete(
                $storeBanner->image_path
            );
        }

        $imagePath = $newImage->store(
            'store/banners',
            'public'
        );
    }

    $storeBanner->update([
        'title' => $validated['title'],

        'image_path' => $imagePath,

        'link_url' =>
            $validated['link_url']
            ?? null,

        'sort_order' =>
            $validated['sort_order']
            ?? 0,

        'is_active' =>
            $request->boolean('is_active'),

        'starts_at' =>
            $validated['starts_at']
            ?? null,

        'ends_at' =>
            $validated['ends_at']
            ?? null,
    ]);

    return redirect()
        ->route('store-banners.index')
        ->with(
            'success',
            'Banner updated successfully.'
        );
}

    public function destroy(
        StoreBanner $storeBanner
    ) {
        if (
            $storeBanner->image_path
            && Storage::disk('public')
                ->exists(
                    $storeBanner->image_path
                )
        ) {
            Storage::disk('public')
                ->delete(
                    $storeBanner->image_path
                );
        }

        $storeBanner->delete();

        return redirect()
            ->route('store-banners.index')
            ->with(
                'success',
                'Banner deleted successfully.'
            );
    }
}