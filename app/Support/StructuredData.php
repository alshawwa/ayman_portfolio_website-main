<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Work;
use Illuminate\Support\Collection;

/**
 * schema.org nodes (JSON-LD). Nodes reference each other by @id so the
 * graph stays consistent across pages.
 */
final class StructuredData
{
    public static function personId(): string
    {
        return localized_route('home').'#person';
    }

    /** @param Collection<int, Skill> $skills */
    public static function person(Profile $profile, Collection $skills): array
    {
        return array_filter([
            '@type' => 'Person',
            '@id' => self::personId(),
            'name' => $profile->name,
            'alternateName' => $profile->translate('name', 'en'),
            'jobTitle' => $profile->title,
            'description' => $profile->bio,
            'url' => localized_route('home'),
            'image' => $profile->getFirstMediaUrl('hero', 'md') ?: null,
            'email' => $profile->email ? "mailto:{$profile->email}" : null,
            'telephone' => $profile->whatsapp,
            'knowsAbout' => $skills->pluck('title')->filter()->values()->all(),
            'sameAs' => $profile->sameAs(),
            'address' => self::address(),
        ]);
    }

    public static function professionalService(Profile $profile): array
    {
        return array_filter([
            '@type' => 'ProfessionalService',
            '@id' => localized_route('home').'#service',
            'name' => $profile->name.' — '.$profile->title,
            'url' => localized_route('home'),
            'image' => $profile->getFirstMediaUrl('hero', 'md') ?: null,
            'telephone' => $profile->whatsapp,
            'founder' => ['@id' => self::personId()],
            'address' => self::address(),
            'areaServed' => ['@type' => 'Place', 'name' => __('site.geo.region')],
        ]);
    }

    /** @param list<array{0: string, 1: string}> $items [name, url] pairs */
    public static function breadcrumbs(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn (array $item, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item[0],
                'item' => $item[1],
            ])->all(),
        ];
    }

    /** @param iterable<Work> $works */
    public static function collection(Category $category, iterable $works): array
    {
        return [
            '@type' => 'CollectionPage',
            'name' => $category->name,
            'description' => $category->intro,
            'url' => $category->url(),
            'author' => ['@id' => self::personId()],
            'hasPart' => collect($works)->map(fn (Work $work) => [
                '@type' => 'CreativeWork',
                'name' => $work->title,
                'url' => $work->url(),
            ])->values()->all(),
        ];
    }

    public static function work(Work $work): array
    {
        $video = $work->video();
        $cover = $work->cover()?->getUrl('lg') ?: $video?->posterUrl();

        if ($video) {
            return array_filter([
                '@type' => 'VideoObject',
                'name' => $work->title,
                'description' => $work->description ?: $work->title,
                'thumbnailUrl' => $cover,
                'uploadDate' => ($work->produced_on ?? $work->published_at)?->toAtomString(),
                'duration' => $work->video_duration ? 'PT'.$work->video_duration.'S' : null,
                'embedUrl' => $video->embedUrl(),
                'contentUrl' => $video->watchUrl(),
                'creator' => ['@id' => self::personId()],
            ]);
        }

        return [
            '@type' => 'ImageGallery',
            'name' => $work->title,
            'description' => $work->description,
            'url' => $work->url(),
            'author' => ['@id' => self::personId()],
            'image' => $work->getMedia('gallery')->map(fn ($media, $i) => array_filter([
                '@type' => 'ImageObject',
                'contentUrl' => $media->getUrl('lg'),
                'caption' => $work->altFor($i + 1),
                'width' => $media->getCustomProperty('width'),
                'height' => $media->getCustomProperty('height'),
            ]))->values()->all(),
        ];
    }

    private static function address(): array
    {
        return [
            '@type' => 'PostalAddress',
            'addressLocality' => __('site.geo.locality'),
            'addressRegion' => __('site.geo.region'),
            'addressCountry' => 'PS',
        ];
    }
}
