<?php

namespace App\Filament\Resources\Works\Tables;

use App\Enums\WorkKind;
use App\Enums\WorkStatus;
use App\Models\Work;
use App\Support\CategoryTree;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class WorksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('category'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                SpatieMediaLibraryImageColumn::make('thumbnail')
                    ->label('')
                    ->allCollections()
                    ->conversion('sm')
                    ->limit(1)
                    ->imageHeight(44)
                    ->extraImgAttributes(['class' => 'rounded-md object-cover aspect-[4/3]']),
                TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->weight('medium')
                    ->description(fn (Work $record) => $record->client),
                TextColumn::make('category.name')->label('الفئة'),
                TextColumn::make('kind')->label('النوع')->badge()->color('info'),
                TextColumn::make('status')->label('الحالة')->badge(),
                IconColumn::make('is_featured')->label('مميز')->boolean()->trueIcon(Heroicon::Star)->falseIcon(null),
                TextColumn::make('published_at')->label('تاريخ النشر')->date('Y-m-d')->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('الحالة')->options(WorkStatus::class),
                SelectFilter::make('kind')->label('النوع')->options(WorkKind::class),
                SelectFilter::make('category')
                    ->label('الفئة')
                    ->options(fn (CategoryTree $tree) => $tree->flatten()->mapWithKeys(fn ($node) => [
                        $node['category']->id => str_repeat('— ', $node['depth']).$node['category']->name,
                    ]))
                    ->query(fn (Builder $query, array $data, CategoryTree $tree) => $query->when(
                        $data['value'],
                        fn ($query, $id) => $query->whereIn('category_id', $tree->subtreeIds((int) $id)),
                    )),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('عرض')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Work $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    self::setStatusAction('publish', 'نشر', WorkStatus::Published),
                    self::setStatusAction('unpublish', 'تحويل لمسودة', WorkStatus::Draft),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function setStatusAction(string $name, string $label, WorkStatus $status): BulkAction
    {
        return BulkAction::make($name)
            ->label($label)
            ->icon($status === WorkStatus::Published ? Heroicon::OutlinedCheckCircle : Heroicon::OutlinedPencilSquare)
            ->deselectRecordsAfterCompletion()
            // Saved one by one so model events (slug, published_at, cache flush) run.
            ->action(fn (Collection $records) => $records->each->update(['status' => $status]));
    }
}
