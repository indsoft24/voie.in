<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'short_description',
        'category_id',
        'area_id',
        'price',
        'compare_at_price',
        'sku',
        'stock_quantity',
        'model',
        'material',
        'color',
        'shape',
        'size',
        'installation_type',
        'features',
        'specifications',
        'package_contents',
        'faqs',
        'warranty_info',
        'warranty_period',
        'return_policy',
        'country_of_origin',
        'video_url',
        'rating',
        'review_count',
        'is_featured',
        'is_new_arrival',
        'is_best_seller',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'rating' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_new_arrival' => 'boolean',
        'is_best_seller' => 'boolean',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | AUTO SEO FRIENDLY SLUG
    |--------------------------------------------------------------------------
    */

    protected static function boot()
{
    parent::boot();

    static::creating(function ($product) {

        $baseSlug = Str::slug($product->name);

        $count = self::where('slug', 'LIKE', "{$baseSlug}%")->count();

        $product->slug = $count
            ? "{$baseSlug}-" . ($count + 1)
            : $baseSlug;
    });
}

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->compare_at_price && $this->compare_at_price > $this->price) {
            return round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
        }
        return 0;
    }
}