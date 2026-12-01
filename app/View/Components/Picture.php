<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Responsive <img> for a media item: WebP srcset from the generated renditions,
 * intrinsic width/height (no layout shift) and lazy loading unless marked eager.
 */
class Picture extends Component
{
    public function __construct(
        public ?Media $media,
        public string $alt,
        public string $sizes = '100vw',
        public bool $eager = false,
    ) {}

    public function render(): View
    {
        return view('components.picture');
    }

    /** @return array{0: ?int, 1: ?int} */
    public function dimensions(): array
    {
        return [$this->media?->getCustomProperty('width'), $this->media?->getCustomProperty('height')];
    }

    /** Renditions are fitted inside a square box, so each actual width is derived from the original. */
    public function srcset(): string
    {
        [$width, $height] = $this->dimensions();

        if (! $width || ! $height) {
            return '';
        }

        return collect(config('site.image_sizes'))
            ->map(fn (int $box, string $name) => [$name, (int) round($width * min(1, $box / max($width, $height)))])
            ->unique(fn (array $rendition) => $rendition[1])
            ->map(fn (array $rendition) => $this->media->getUrl($rendition[0]).' '.$rendition[1].'w')
            ->implode(', ');
    }
}
