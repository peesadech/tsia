<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class IllustratorWork extends Model
{
    use HasFactory, HasTranslations;

    public array $translatable = ['title', 'short_description', 'description'];

    protected $fillable = [
        'illustrator_id',
        'title',
        'slug',
        'short_description',
        'description',
        'cover_image',
        'thumbnail_image',
        'year',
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
        static::creating(function (IllustratorWork $work) {
            if (empty($work->slug)) {
                $work->slug = Str::slug($work->getTranslation('title', 'en'));
            }
        });
    }

    public function illustrator(): BelongsTo
    {
        return $this->belongsTo(Illustrator::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class, 'work_id');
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
