<?php

namespace App\Filament\Resources\Equipment;

use App\Enums\EquipmentKind;
use App\Filament\NavigationGroup;
use App\Filament\Resources\Equipment\Pages\ManageEquipment;
use App\Filament\Support\Translatable;
use App\Models\Equipment;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use UnitEnum;

class EquipmentResource extends Resource
{
    protected static ?string $model = Equipment::class;

    protected static ?string $modelLabel = 'قطعة معدات';

    protected static ?string $pluralModelLabel = 'المعدات';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCamera;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::About;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            ToggleButtons::make('kind')
                ->label('النوع')
                ->options(EquipmentKind::class)
                ->default(EquipmentKind::Shooting)
                ->inline()
                ->required()
                ->columnSpanFull(),
            TextInput::make('name')
                ->label('الاسم والموديل')
                ->placeholder('Sony A7 IV')
                ->required()
                ->maxLength(120)
                ->extraInputAttributes(['dir' => 'auto']),
            TextInput::make('brand')->label('العلامة')->maxLength(60)->extraInputAttributes(['dir' => 'ltr']),
            Translatable::make('specs', 'المواصفة', fn ($name) => Textarea::make($name)->rows(2)->maxLength(200)),
            SpatieMediaLibraryFileUpload::make('image')
                ->label('الصورة')
                ->collection('image')
                ->image()
                ->imageEditor()
                ->maxSize(10 * 1024)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultGroup(Group::make('kind')->label('النوع')->getTitleFromRecordUsing(fn (Equipment $record) => $record->kind->getLabel()))
            ->reorderable('sort')
            ->paginated(false)
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->label('')->collection('image')->conversion('sm')->imageHeight(44),
                TextColumn::make('name')->label('الاسم')->weight('medium')->description(fn (Equipment $record) => $record->specs),
                TextColumn::make('brand')->label('العلامة'),
            ])
            ->filters([SelectFilter::make('kind')->label('النوع')->options(EquipmentKind::class)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageEquipment::route('/')];
    }
}
