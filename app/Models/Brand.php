<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'slug', 'website', 'description', 'user_id'];

    protected static function booted(): void
    {
        static::creating(function ($model) {
            // Always generate slug from name, even if slug is provided
            $generatedSlug = $model->generateUniqueSlug($model->name);
            \Log::info("Brand creating - Name: '{$model->name}', Generated slug: '{$generatedSlug}'");
            $model->slug = $generatedSlug;
        });

        static::updating(function ($model) {
            // Regenerate slug if name has changed
            if ($model->isDirty('name')) {
                $generatedSlug = $model->generateUniqueSlug($model->name);
                \Log::info("Brand updating - Name: '{$model->name}', Generated slug: '{$generatedSlug}'");
                $model->slug = $generatedSlug;
            }
        });
    }

    public function generateUniqueSlug($name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        // First try with just the slug
        if (!static::where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
            return $slug;
        }

        // If exists, try with counter
        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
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

    public static function rules($id = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('brands')->ignore($id),
            ],
            'website' => [
                'nullable',
                'url',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
