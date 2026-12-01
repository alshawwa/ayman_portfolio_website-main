<?php

namespace App\Models;

use App\Enums\WorkKind;
use App\Enums\WorkStatus;
use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\InteractsWithImages;
use App\Support\VideoEmbed;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Fillable([
    'category_id', 'title', 'slug', 'kind', 'video_url', 'video_duration', 'client', 'produced_on',
    'description', 'media_alt', 'is_featured', 'status', 'published_at', 'seo_title', 'seo_description',
])]
class Work extends Model implements HasMedia
{
    use FlushesSiteCache, HasTranslations, InteractsWithImages;

    protected array $translatable = ['title', 'client', 'description', 'media_alt', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return [
            'kind' => WorkKind::class,
            'status' => WorkStatus::class,
            'produced_on' => 'date',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'video_duration' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Work $work) {
            // English title is preferred for the slug; translate() falls back to Arabic, which gets transliterated.
            $work->slug = Str::slug($work->slug ?: $work->translate('title', 'en')) ?: Str::lower(Str::random(10));

            if ($work->status === WorkStatus::Published && ! $work->published_at) {
                $work->published_at = now();
            }
        });
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', WorkStatus::Published)->where('published_at', '<=', now());
    }

    /** Featured first, then newest. */
    #[Scope]
    protected function showcase(Builder $query): void
    {
        $query->orderByDesc('is_featured')->orderByDesc('published_at');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function isPublished(): bool
    {
        return $this->status === WorkStatus::Published && $this->published_at?->isPast();
    }

    public function url(?string $locale = null): string
    {
        return localized_route('portfolio.show', ['path' => $this->category->path().'/'.$this->slug], $locale);
    }

    public function cover(): ?Media
    {
        return $this->getFirstMedia('cover') ?? $this->getFirstMedia('gallery');
    }

    public function video(): ?VideoEmbed
    {
        return $this->kind === WorkKind::Video ? VideoEmbed::fromUrl($this->video_url) : null;
    }

    /** Alt text for the n-th image (1-based); falls back to the title. */
    public function altFor(int $position = 1): string
    {
        $alt = $this->media_alt ?: $this->title;

        return $position > 1 ? "{$alt} ({$position})" : $alt;
    }

    /** The timecode-style label shown on cards: video duration or production year. */
    public function timecode(): ?string
    {
        if ($this->video_duration) {
            return gmdate($this->video_duration >= 3600 ? 'H:i:s' : 'i:s', $this->video_duration);
        }

        return $this->produced_on?->format('Y');
    }
}
