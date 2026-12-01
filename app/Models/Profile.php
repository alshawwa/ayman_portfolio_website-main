<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\InteractsWithImages;
use App\Support\SiteCache;
use App\Support\WhatsApp;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\MediaLibrary\HasMedia;

#[Fillable([
    'name', 'title', 'headline', 'bio', 'location', 'traits', 'training', 'career_started_year',
    'whatsapp', 'instagram', 'email', 'social_links', 'seo_title', 'seo_description',
])]
class Profile extends Model implements HasMedia
{
    use FlushesSiteCache, HasTranslations, InteractsWithImages;

    protected array $translatable = [
        'name', 'title', 'headline', 'bio', 'location', 'traits', 'training', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'career_started_year' => 'integer',
        ];
    }

    /** The site has exactly one profile row. */
    public static function current(): self
    {
        return Cache::rememberForever(SiteCache::PROFILE, fn () => static::with('media')->firstOrNew());
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero')->singleFile();
        $this->addMediaCollection('og_image')->singleFile();
    }

    public function yearsOfExperience(): ?int
    {
        return $this->career_started_year ? now()->year - $this->career_started_year : null;
    }

    public function whatsappUrl(?string $text = null): ?string
    {
        return $this->whatsapp ? WhatsApp::url($this->whatsapp, $text) : null;
    }

    public function instagramUrl(): ?string
    {
        return $this->instagram ? 'https://www.instagram.com/'.ltrim($this->instagram, '@') : null;
    }

    /** @return list<string> Public profile URLs, used for schema.org `sameAs`. */
    public function sameAs(): array
    {
        return array_values(array_filter([$this->instagramUrl(), ...($this->social_links ?? [])]));
    }
}
