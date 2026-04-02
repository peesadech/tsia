<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class Illustrator extends Model
{
    use HasFactory, HasTranslations;

    public array $translatable = ['name', 'title', 'short_bio', 'full_bio'];

    protected $fillable = [
        'name',
        'slug',
        'title',
        'short_bio',
        'full_bio',
        'profile_image',
        'cover_image',
        'website_url',
        'facebook_url',
        'instagram_url',
        'sort_order',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Illustrator $illustrator) {
            if (empty($illustrator->slug)) {
                $illustrator->slug = Str::slug($illustrator->getTranslation('name', 'en'));
            }
        });
    }

    public function works(): HasMany
    {
        return $this->hasMany(IllustratorWork::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc');
    }
}
