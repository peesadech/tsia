<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    use HasFactory;

    protected $table = 'personnel';

    protected $fillable = [
        'department_id',
        'position_id',
        'name',
        'position',
        'email',
        'phone',
        'image',
        'short_bio',
        'sort_order',
        'is_active',
        'is_featured',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $person) {
            if (auth('admin')->check()) {
                $person->created_by = auth('admin')->id();
                $person->updated_by = auth('admin')->id();
            }
        });

        static::updating(function (self $person) {
            if (auth('admin')->check()) {
                $person->updated_by = auth('admin')->id();
            }
        });
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function positionRelation()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function getDisplayPositionAttribute(): ?string
    {
        return $this->positionRelation?->name ?? $this->position;
    }

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_substr($word, 0, 1);
        }
        return mb_strtoupper($initials);
    }
}
