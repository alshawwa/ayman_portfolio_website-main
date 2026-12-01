<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\InteractsWithImages;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

#[Fillable(['organization', 'role', 'description', 'started_on', 'ended_on'])]
class Experience extends Model implements HasMedia
{
    use FlushesSiteCache, HasTranslations, InteractsWithImages;

    protected array $translatable = ['organization', 'role', 'description'];

    protected function casts(): array
    {
        return [
            'started_on' => 'date',
            'ended_on' => 'date',
        ];
    }

    /** Collaborations overlap, so they are listed by most recent activity, current ones first. */
    protected static function booted(): void
    {
        static::addGlobalScope('ordered', fn (Builder $query) => $query
            ->orderByRaw('ended_on is not null')
            ->orderByDesc('ended_on')
            ->orderByDesc('started_on'));
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
    }

    public function isCurrent(): bool
    {
        return $this->ended_on === null;
    }

    /**
     * Where this collaboration sits on a timeline spanning [$from, $to) years, as percentages.
     *
     * @return array{start: float, width: float}
     */
    public function timelinePosition(int $from, int $to): array
    {
        $toYears = fn (CarbonInterface $date) => $date->year + ($date->dayOfYear - 1) / 365;
        $span = max(1, $to - $from);

        $start = $toYears($this->started_on) - $from;
        $end = $toYears($this->ended_on ?? now()) - $from;

        return [
            'start' => round(100 * $start / $span, 2),
            'width' => round(100 * max($end - $start, 0.08) / $span, 2),
        ];
    }

    public function period(): string
    {
        $start = $this->started_on->year;
        $end = $this->isCurrent() ? __('site.experience.present') : $this->ended_on->year;

        return $start === $end ? (string) $start : "{$start} – {$end}";
    }
}
