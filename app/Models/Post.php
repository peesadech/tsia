<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'featured_image',
        'gallery_images',
        'category_id',
        'author_id',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
        'meta_keywords',
        'sort_order',
        'is_featured',
        'created_by',
        'updated_by',
    ];

    public array $translatable = ['title', 'summary', 'content', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(PostCategory::class, 'category_id');
    }

    public function author()
    {
        return $this->belongsTo(Admin::class, 'author_id');
    }

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function versions()
    {
        return $this->morphMany(ContentVersion::class, 'versionable');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', 'scheduled')
            ->where('published_at', '>', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, fn($q, $search) =>
                $q->where('title', 'like', "%{$search}%")
            )
            ->when($filters['category'] ?? null, fn($q, $cat) =>
                $q->where('category_id', $cat)
            )
            ->when($filters['status'] ?? null, fn($q, $status) =>
                $q->where('status', $status)
            )
            ->when($filters['author'] ?? null, fn($q, $author) =>
                $q->where('author_id', $author)
            );
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'published' => ['label' => 'Live', 'color' => 'green'],
            'scheduled' => ['label' => 'Scheduled', 'color' => 'blue'],
            'draft' => ['label' => 'Draft', 'color' => 'gray'],
            'archived' => ['label' => 'Archived', 'color' => 'red'],
            default => ['label' => ucfirst($this->status), 'color' => 'gray'],
        };
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return null;
    }
}
