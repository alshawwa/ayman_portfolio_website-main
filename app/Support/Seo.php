<?php

namespace App\Support;

use App\Models\Profile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Everything the layout needs for <head>: title, description, canonical,
 * hreflang alternates, Open Graph and JSON-LD. Built per page by controllers.
 */
final class Seo
{
    public ?string $description = null;

    public ?string $image = null;

    public string $type = 'website';

    public bool $indexable = true;

    /** @var list<array<string, mixed>> */
    public array $schema = [];

    /** @var array<string, string> locale => url */
    public array $alternates;

    public string $canonical;

    public function __construct(public string $title)
    {
        $this->alternates = self::currentAlternates();
        $this->canonical = $this->alternates[app()->getLocale()] ?? url()->current();
    }

    /** "{page title} | {site name}", or the site title alone for the home page. */
    public static function make(?string $title = null): self
    {
        $profile = Profile::current();
        $site = $profile->seo_title ?: $profile->name;

        $seo = new self($title ? "{$title} | {$profile->name}" : (string) $site);
        $seo->description = $profile->seo_description;
        $seo->image = $profile->getFirstMediaUrl('og_image', 'lg') ?: $profile->getFirstMediaUrl('hero', 'lg') ?: null;

        return $seo;
    }

    public function description(?string $text): self
    {
        if (filled($text)) {
            $this->description = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($text))), 160);
        }

        return $this;
    }

    public function image(?string $url): self
    {
        $this->image = $url ?: $this->image;

        return $this;
    }

    public function type(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function noindex(): self
    {
        $this->indexable = false;

        return $this;
    }

    /** @param array<string, mixed> ...$nodes */
    public function schema(array ...$nodes): self
    {
        array_push($this->schema, ...$nodes);

        return $this;
    }

    public function jsonLd(): ?string
    {
        if ($this->schema === []) {
            return null;
        }

        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $this->schema],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG,
        );
    }

    /**
     * The current page in every locale. Public routes are registered per locale
     * with identical parameters (slugs are shared), so swapping the name prefix is enough.
     *
     * @return array<string, string>
     */
    private static function currentAlternates(): array
    {
        $route = Route::current();
        $name = $route?->getName();

        if (! $name || ! str_contains($name, '.')) {
            return [];
        }

        $base = Str::after($name, '.');
        $page = (int) request()->query('page', 1);
        $parameters = $route->parameters() + ($page > 1 ? ['page' => $page] : []);

        return collect(config('site.locales'))
            ->keys()
            ->mapWithKeys(fn (string $locale) => [$locale => localized_route($base, $parameters, $locale)])
            ->all();
    }
}
