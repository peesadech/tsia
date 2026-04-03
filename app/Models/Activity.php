<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'type',
        'subject_type',
        'subject_id',
        'description',
        'properties',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    public static function log(string $type, Model $subject, string $description, ?array $properties = null): self
    {
        return static::create([
            'admin_id' => auth('admin')->id(),
            'type' => $type,
            'subject_type' => get_class($subject),
            'subject_id' => $subject->getKey(),
            'description' => $description,
            'properties' => $properties,
        ]);
    }

    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'created' => 'plus-circle',
            'updated' => 'edit',
            'deleted' => 'trash-2',
            'published' => 'globe',
            'archived' => 'archive',
            default => 'activity',
        };
    }

    public function getColorAttribute(): string
    {
        return match ($this->type) {
            'created' => 'green',
            'updated' => 'yellow',
            'deleted' => 'red',
            'published' => 'green',
            'archived' => 'gray',
            default => 'blue',
        };
    }
}
