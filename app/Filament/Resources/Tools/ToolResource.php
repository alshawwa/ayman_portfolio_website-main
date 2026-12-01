<?php

namespace App\Filament\Resources\Tools;

use App\Filament\NavigationGroup;
use App\Filament\Resources\Tools\Pages\ManageTools;
use App\Models\Tool;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ToolResource extends Resource
{
    protected static ?string $model = Tool::class;

    protected static ?string $modelLabel = 'أداة';

    protected static ?string $pluralModelLabel = 'الأدوات والبرامج';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCommandLine;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::About;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')
                ->label('اسم البرنامج')
                ->placeholder('Adobe Premiere Pro')
                ->required()
                ->maxLength(80)
                ->extraInputAttributes(['dir' => 'ltr']),
            SpatieMediaLibraryFileUpload::make('logo')
                ->label('الشعار')
                ->collection('logo')
                ->image()
                ->maxSize(2048),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->paginated(false)
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')->label('')->collection('logo')->conversion('sm')->imageHeight(32),
                TextColumn::make('name')->label('البرنامج')->weight('medium'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTools::route('/')];
    }
}
