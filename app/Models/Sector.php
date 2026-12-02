<?php

namespace App\Models;

use Database\Factories\SectorFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sector extends Model
{
    /** @use HasFactory<SectorFactory> */
    use HasFactory;

    protected $fillable = ['name', 'short_name', 'slug', 'icon', 'sort_order'];

    public function dinners(): HasMany
    {
        return $this->hasMany(Dinner::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** Libellé court utilisé pour les filtres et les pastilles. */
    public function badgeLabel(): string
    {
        return $this->short_name ?: $this->name;
    }
}
