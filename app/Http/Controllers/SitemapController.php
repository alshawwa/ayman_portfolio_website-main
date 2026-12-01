<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Support\CategoryTree;
use App\Support\SiteCache;
use Carbon\CarbonInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * Cached until content changes (see SiteCache), so publishing a work updates it automatically.
 */
class SitemapController extends Controller
{
    public function __invoke(CategoryTree $tree): Response
    {
        $xml = Cache::rememberForever(SiteCache::SITEMAP, function () use ($tree) {
            $sitemap = Sitemap::create();
            $add = fn (callable $url, ?CarbonInterface $modified = null, ?string $image = null) => $this->addLocalized($sitemap, $url, $modified, $image);

            $add(fn ($locale) => localized_route('home', [], $locale));
            $add(fn ($locale) => localized_route('portfolio', [], $locale));

            foreach ($tree->flatten() as ['category' => $category]) {
                $add(fn ($locale) => $category->url($locale), $category->updated_at);
            }

            Work::published()->with(['media', 'category'])->lazy()->each(fn (Work $work) => $add(
                fn ($locale) => $work->url($locale),
                $work->updated_at,
                $work->cover()?->getUrl('lg'),
            ));

            return $sitemap->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /** One <url> per locale, each listing every language version via hreflang. */
    private function addLocalized(Sitemap $sitemap, callable $url, ?CarbonInterface $modified, ?string $image): void
    {
        $locales = array_keys(config('site.locales'));

        foreach ($locales as $locale) {
            $tag = Url::create($url($locale));

            foreach ($locales as $alternate) {
                $tag->addAlternate($url($alternate), $alternate);
            }

            if ($modified) {
                $tag->setLastModificationDate($modified);
            }

            if ($image) {
                $tag->addImage($image);
            }

            $sitemap->add($tag);
        }
    }
}
