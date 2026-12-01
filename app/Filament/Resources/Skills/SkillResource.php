<?php

namespace App\Filament\Resources\Skills;

use App\Enums\SkillIcon;
use App\Filament\NavigationGroup;
use App\Filament\Resources\Skills\Pages\ManageSkills;
use App\Filament\Support\Translatable;
use App\Models\Skill;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $modelLabel = 'مهارة';

    protected static ?string $pluralModelLabel = 'المهارات';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::About;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Translatable::make('title', 'المهارة', fn ($name) => TextInput::make($name)->maxLength(80), required: true),
            Translatable::make('description', 'وصف قصير', fn ($name) => Textarea::make($name)->rows(2)->maxLength(200)),
            Select::make('icon')->label('الأيقونة')->options(SkillIcon::class),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->paginated(false)
            ->columns([
                TextColumn::make('title')->label('المهارة')->weight('medium')->description(fn (Skill $record) => $record->description),
                TextColumn::make('icon')->label('الأيقونة')->badge()->color('gray'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSkills::route('/')];
    }
}
