<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    protected $table = 'portfolio';
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (self $portfolio): void {
            if (! $portfolio->slug || $portfolio->isDirty('portfolio_name')) {
                $portfolio->slug = static::generateUniqueSlug($portfolio->portfolio_name, $portfolio->id);
            }
        });
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'portfolio_id');
    }

    public function publishedProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'portfolio_id')->where('project_status', 'published');
    }

    protected static function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $slug = Str::slug($value) ?: 'portfolio';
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
