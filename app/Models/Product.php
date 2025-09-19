<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'compare_at_price',
        'cost_per_item',
        'sku',
        'barcode',
        'quantity',
        'security_stock',
        'is_visible',
        'brand_id',
        'category_id',
        'images',
        'is_available',
        'can_be_returned',
        'shipping_required',
        'published_at',
        'user_id',
    ];

    protected $casts = [
        'images' => 'array',
        'shipping_required' => 'boolean',
        'can_be_returned' => 'boolean',
        'is_visible' => 'boolean',
        'is_available' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (!$model->slug) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class)->withDefault();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withDefault();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    public function generateUniqueSlug($name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        // First try with just the slug
        if (!static::where('slug', $slug)->exists()) {
            return $slug;
        }

        // If exists, try with counter
        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;

            // If we've tried 100 times, add timestamp to ensure uniqueness
            if ($counter > 100) {
                $slug = $originalSlug . '-' . time();
                break;
            }
        }

        return $slug;
    }
}
