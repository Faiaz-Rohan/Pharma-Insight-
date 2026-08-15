<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $sellingPrice = (float) $this->unit_price;
        $mrp = $this->mrp !== null
            ? (float) $this->mrp
            : null;

        $discountPercent = null;

        if ($mrp !== null && $mrp > $sellingPrice && $mrp > 0) {
            $discountPercent = (int) round(
                (($mrp - $sellingPrice) / $mrp) * 100
            );
        }

        return [
            'id' => $this->id,
            'product_code' => $this->product_code,
            'barcode' => $this->barcode,

            'name' => $this->product_name,
            'slug' => $this->slug,
            'strength' => $this->strength,
            'generic_name' => $this->generic_name,
            'manufacturer' => $this->manufacturer,
            'company' => $this->company,
            'product_source' => $this->product_source,

            'dosage_form' => $this->dosage_form,
            'pack_size' => $this->pack_size,
            'unit' => $this->unit,

            'selling_price' => $sellingPrice,
            'mrp' => $mrp,
            'discount_percent' => $discountPercent,

            'available_stock' => (int) ($this->available_stock ?? 0),
            'nearest_expiry_date' => $this->nearest_expiry_date,

            'prescription_required' =>
                (bool) $this->prescription_required,

            'is_featured' => (bool) $this->is_featured,
            'is_online_visible' => (bool) $this->is_online_visible,

            'short_description' => $this->short_description,
            'description' => $this->description,

            'image_url' => $this->getImageUrl(),

            'categories' => $this->storeCategories
                ->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'icon' => $category->icon,
                    ];
                })
                ->values(),
        ];
    }

    private function getImageUrl(): ?string
    {
        $path = trim((string) $this->image_path);

        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (Str::startsWith($path, 'storage/')) {
            return url($path);
        }

        return url(
            Storage::disk('public')->url($path)
        );
    }
}