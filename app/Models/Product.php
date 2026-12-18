<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'product_category_id',
        'sku',
        'image',
        'price',
        'sale_price',
        'stock',
        'short_description',
        'description',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
    
    public function scopeActiveCategory($query)
{
    return $query->whereHas('category', function ($q) {
        $q->where('is_active', 1);
    });
}

public function scopeSortByCategory($query)
{
    return $query->orderBy('product_category_id', 'asc');
}

    public function media()
    {
        return $this->morphMany(Media::class, 'related')
            ->where('media_type', 'image')
            ->orderBy('sort_order');
    }

    public function featuredImage()
    {
        return $this->morphOne(Media::class, 'related')
            ->where('media_type', 'image')
            ->orderBy('sort_order');
    }

    public function getFinalPriceAttribute()
    {
        return $this->sale_price && $this->sale_price > 0
            ? $this->sale_price
            : $this->price;
    }

    public function getIsInStockAttribute()
    {
        return $this->stock > 0;
    }
}