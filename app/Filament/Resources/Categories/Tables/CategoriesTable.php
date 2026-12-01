<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('parent')->withCount(['works', 'children']))
            // Grouped by parent; drag to reorder siblings.
            ->defaultGroup(
                Group::make('parent_id')
                    ->label('الفئة الأب')
                    ->getTitleFromRecordUsing(fn (Category $record) => $record->parent?->name ?? 'الفئات الرئيسية')
                    ->orderQueryUsing(fn (Builder $query) => $query->orderByRaw('parent_id is not null')->orderBy('parent_id'))
                    ->collapsible(),
            )
            ->defaultSort('sort')
            ->reorderable('sort')
            ->paginated(false)
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')
                    ->label('')
                    ->collection('cover')
                    ->conversion('sm')
                    ->imageHeight(36),
                TextColumn::make('name')->label('الاسم')->weight('medium')->searchable(),
                TextColumn::make('path')
                    ->label('الرابط')
                    ->state(fn (Category $record) => '/portfolio/'.$record->path())
                    ->fontFamily('mono')
                    ->color('gray'),
                TextColumn::make('works_count')->label('الأعمال')->badge(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('عرض')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Category $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
                // A category is removed only once its works and sub-categories have been moved.
                DeleteAction::make()
                    ->disabled(fn (Category $record) => $record->works_count || $record->children_count)
                    ->tooltip(fn (Category $record) => $record->works_count || $record->children_count
                        ? 'انقل الأعمال والفئات الفرعية أولاً'
                        : null),
            ]);
    }
}
