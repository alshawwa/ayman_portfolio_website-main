<?php

namespace App\Models\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Every uploaded image gets WebP renditions used to build `srcset`
 * (see resources/views/components/picture.blade.php).
 */
trait InteractsWithImages
{
    use InteractsWithMedia;

    public function registerMediaConversions(?Media $media = null): void
    {
        foreach (config('site.image_sizes') as $name => $size) {
            $this->addMediaConversion($name)
                ->fit(Fit::Max, $size, $size)
                ->format('webp')
                ->quality(80)
                ->nonQueued();
        }
    }
}
