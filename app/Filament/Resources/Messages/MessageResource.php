<?php

namespace App\Filament\Resources\Messages;

use App\Enums\RequestType;
use App\Filament\NavigationGroup;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Filament\Resources\Messages\Pages\ViewMessage;
use App\Models\Message;
use App\Support\WhatsApp;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static ?string $modelLabel = 'رسالة';

    protected static ?string $pluralModelLabel = 'الرسائل';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Inbox;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $unread = Message::unread()->count();

        return $unread ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'primary';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()
                ->columns(['default' => 1, 'md' => 3])
                ->schema([
                    TextEntry::make('name')->label('الاسم'),
                    TextEntry::make('request_type')->label('نوع الطلب')->badge(),
                    TextEntry::make('created_at')->label('التاريخ')->dateTime('Y-m-d H:i'),
                    TextEntry::make('phone')->label('الهاتف')->placeholder('—')->copyable()->extraAttributes(['dir' => 'ltr']),
                    TextEntry::make('email')->label('البريد')->placeholder('—')->copyable()->extraAttributes(['dir' => 'ltr']),
                    TextEntry::make('work.title')
                        ->label('بخصوص العمل')
                        ->placeholder('—')
                        ->url(fn (Message $record) => $record->work?->url(), shouldOpenInNewTab: true),
                    TextEntry::make('body')->label('الرسالة')->columnSpanFull()->extraAttributes(['class' => 'whitespace-pre-line']),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('work.category'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')
                    ->label('')
                    ->state(fn (Message $record) => $record->read_at === null)
                    ->boolean()
                    ->trueIcon(Heroicon::Envelope)
                    ->falseIcon(Heroicon::OutlinedEnvelopeOpen)
                    ->trueColor('primary')
                    ->falseColor('gray'),
                TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->weight(fn (Message $record) => $record->read_at ? 'normal' : 'bold')
                    ->description(fn (Message $record) => str($record->body)->limit(70)),
                TextColumn::make('request_type')->label('النوع')->badge(),
                TextColumn::make('work.title')->label('العمل')->placeholder('—')->toggleable(),
                TextColumn::make('created_at')->label('التاريخ')->since()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label('الحالة')->nullable()->trueLabel('مقروءة')->falseLabel('غير مقروءة'),
                SelectFilter::make('request_type')->label('النوع')->options(RequestType::class),
            ])
            ->recordActions([
                ViewAction::make(),
                self::replyAction(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    /** Reply where the visitor can be reached: WhatsApp if they left a phone, otherwise email. */
    public static function replyAction(): Action
    {
        return Action::make('reply')
            ->label('رد')
            ->icon(Heroicon::OutlinedChatBubbleLeftRight)
            ->color('primary')
            ->visible(fn (Message $record) => $record->phone || $record->email)
            ->url(fn (Message $record) => $record->phone
                ? WhatsApp::url($record->phone, "مرحباً {$record->name}، ")
                : "mailto:{$record->email}", shouldOpenInNewTab: true);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMessages::route('/'),
            'view' => ViewMessage::route('/{record}'),
        ];
    }
}
