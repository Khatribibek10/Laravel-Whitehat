<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $table = 'project';
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (self $project): void {
            if (! $project->slug || $project->isDirty('project_title')) {
                $project->slug = static::generateUniqueSlug($project->project_title, $project->id);
            }
        });
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('project_status', 'published');
    }

    protected static function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $slug = Str::slug($value) ?: 'project-item';
        $originalSlug = $slug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
