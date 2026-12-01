<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMessages extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'آخر الرسائل';

    public function table(Table $table): Table
    {
        return $table
            ->query(Message::query()->latest()->limit(5))
            ->paginated(false)
            ->emptyStateHeading('لا توجد رسائل بعد')
            ->columns([
                TextColumn::make('name')
                    ->label('الاسم')
                    ->weight(fn (Message $record) => $record->read_at ? 'normal' : 'bold')
                    ->description(fn (Message $record) => str($record->body)->limit(80)),
                TextColumn::make('request_type')->label('النوع')->badge(),
                TextColumn::make('created_at')->label('التاريخ')->since(),
            ])
            ->recordUrl(fn (Message $record) => MessageResource::getUrl('view', ['record' => $record]))
            ->headerActions([
                Action::make('all')->label('كل الرسائل')->url(MessageResource::getUrl('index'))->link(),
            ]);
    }
}
