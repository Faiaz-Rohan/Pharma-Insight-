<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StoreCategory extends Model
{
    protected $table = 'store_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'image_path',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_store_category',
            'store_category_id',
            'product_id'
        )->withTimestamps();
    }
}