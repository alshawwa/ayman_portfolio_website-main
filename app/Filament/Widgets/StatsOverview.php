<?php

namespace App\Filament\Widgets;

use App\Enums\WorkStatus;
use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Works\WorkResource;
use App\Models\Category;
use App\Models\Message;
use App\Models\Work;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $counts = Work::toBase()
            ->selectRaw('count(*) as total')
            ->selectRaw('sum(case when status = ? then 1 else 0 end) as drafts', [WorkStatus::Draft->value])
            ->first();

        return [
            Stat::make('الأعمال المنشورة', $counts->total - $counts->drafts)
                ->icon(Heroicon::OutlinedPhoto)
                ->url(WorkResource::getUrl('index')),
            Stat::make('مسودات', (int) $counts->drafts)
                ->icon(Heroicon::OutlinedPencilSquare)
                ->color('gray')
                ->url(WorkResource::getUrl('index', ['filters' => ['status' => ['value' => WorkStatus::Draft->value]]])),
            Stat::make('رسائل جديدة', Message::unread()->count())
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('primary')
                ->url(MessageResource::getUrl('index')),
            Stat::make('الفئات', Category::count())
                ->icon(Heroicon::OutlinedFolder),
        ];
    }
}
