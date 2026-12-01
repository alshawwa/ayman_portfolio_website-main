<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Content changes rarely, so shared lookups are cached forever and flushed
 * whenever a portfolio model or media item changes.
 */
final class SiteCache
{
    public const PROFILE = 'site.profile';

    public const CATEGORIES = 'site.categories';

    public const SITEMAP = 'site.sitemap';

    public static function flush(): void
    {
        foreach ([self::PROFILE, self::CATEGORIES, self::SITEMAP] as $key) {
            Cache::forget($key);
        }

        app()->forgetInstance(CategoryTree::class);
    }
}
