<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'slug', 'content', 'author_id', 'category_id'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class)->withDefault();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withDefault();
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (! $model->slug) {
                $model->slug = Str::slug($model->title);
            }
        });
    }
}
