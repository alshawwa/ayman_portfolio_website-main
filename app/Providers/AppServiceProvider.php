<?php

namespace App\Providers;

use App\Models\Profile;
use App\Support\CategoryTree;
use App\Support\SiteCache;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CategoryTree::class);
    }

    public function boot(): void
    {
        // Catch N+1 queries and typos in development; stay lenient in production.
        Model::shouldBeStrict(! $this->app->isProduction());

        RateLimiter::for('contact', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));

        $this->registerMediaHooks();

        View::composer('components.layouts.app', fn ($view) => $view->with('profile', Profile::current()));
    }

    private function registerMediaHooks(): void
    {
        // Store intrinsic dimensions so <img> can carry width/height and avoid layout shift.
        Event::listen(function (MediaHasBeenAddedEvent $event) {
            $media = $event->media;

            if (str_starts_with($media->mime_type, 'image/') && $size = @getimagesize($media->getPath())) {
                $media->setCustomProperty('width', $size[0])->setCustomProperty('height', $size[1])->saveQuietly();
            }
        });

        Media::saved(fn () => SiteCache::flush());
        Media::deleted(fn () => SiteCache::flush());
    }
}
