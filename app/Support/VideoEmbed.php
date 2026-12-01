<?php

namespace App\Support;

/**
 * Videos are hosted externally. The page shows a poster and loads the player
 * only after the visitor clicks play.
 */
final readonly class VideoEmbed
{
    private function __construct(
        public string $provider,
        public string $id,
    ) {}

    public static function fromUrl(?string $url): ?self
    {
        if (! $url) {
            return null;
        }

        $youtube = '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([\w-]{11})~';

        return match (true) {
            (bool) preg_match($youtube, $url, $m) => new self('youtube', $m[1]),
            (bool) preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m) => new self('vimeo', $m[1]),
            default => null,
        };
    }

    public function embedUrl(): string
    {
        return match ($this->provider) {
            'youtube' => "https://www.youtube-nocookie.com/embed/{$this->id}?autoplay=1&rel=0",
            'vimeo' => "https://player.vimeo.com/video/{$this->id}?autoplay=1&dnt=1",
        };
    }

    public function watchUrl(): string
    {
        return match ($this->provider) {
            'youtube' => "https://www.youtube.com/watch?v={$this->id}",
            'vimeo' => "https://vimeo.com/{$this->id}",
        };
    }

    /** Provider thumbnail, used when no cover image was uploaded. */
    public function posterUrl(): ?string
    {
        return $this->provider === 'youtube' ? "https://i.ytimg.com/vi/{$this->id}/hqdefault.jpg" : null;
    }
}
