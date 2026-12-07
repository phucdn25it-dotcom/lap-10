<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'price', 'image', 'description', 'content', 'stock', 'visible', 'category_id', 'brand_id'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('visible', true)->where(function (Builder $query) {
            $query->whereNull('category_id')->orWhereHas('category', fn (Builder $q) => $q->where('visible', true));
        })->where(function (Builder $query) {
            $query->whereNull('brand_id')->orWhereHas('brand', fn (Builder $q) => $q->where('visible', true));
        });
    }
}
