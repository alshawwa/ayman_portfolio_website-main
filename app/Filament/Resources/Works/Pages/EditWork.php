<?php

namespace App\Filament\Resources\Works\Pages;

use App\Filament\Resources\Works\WorkResource;
use App\Models\Work;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditWork extends EditRecord
{
    protected static string $resource = WorkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Drafts are visible to the logged-in admin, so this doubles as a preview.
            Action::make('preview')
                ->label(fn (Work $record) => $record->isPublished() ? 'عرض في الموقع' : 'معاينة')
                ->icon(Heroicon::OutlinedEye)
                ->color('gray')
                ->url(fn (Work $record) => $record->url(), shouldOpenInNewTab: true),
            DeleteAction::make(),
        ];
    }
}
