<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\InteractsWithImages;
use App\Support\CategoryTree;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;

#[Fillable(['parent_id', 'name', 'slug', 'intro', 'seo_title', 'seo_description', 'sort'])]
class Category extends Model implements HasMedia
{
    use FlushesSiteCache, HasTranslations, InteractsWithImages;

    protected array $translatable = ['name', 'intro', 'seo_title', 'seo_description'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort');
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    /** Slug path from the root, e.g. "photography/charity". */
    public function path(): string
    {
        return app(CategoryTree::class)->path($this->id);
    }

    public function url(?string $locale = null): string
    {
        return localized_route('portfolio.show', ['path' => $this->path()], $locale);
    }

    /** Categories with works or sub-categories must be emptied first. */
    public function isDeletable(): bool
    {
        return ! $this->children()->exists() && ! $this->works()->exists();
    }
}
