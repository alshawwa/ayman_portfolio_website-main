<?php

namespace App\Filament\Resources\Experiences;

use App\Filament\NavigationGroup;
use App\Filament\Resources\Experiences\Pages\ManageExperiences;
use App\Filament\Support\Translatable;
use App\Models\Experience;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static ?string $modelLabel = 'خبرة';

    protected static ?string $pluralModelLabel = 'الخبرات';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::About;

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Translatable::make('organization', 'الجهة', fn ($name) => TextInput::make($name)->maxLength(120), required: true),
            Translatable::make('role', 'الدور', fn ($name) => TextInput::make($name)->maxLength(120)),
            DatePicker::make('started_on')->label('من')->native(false)->displayFormat('F Y')->required(),
            DatePicker::make('ended_on')
                ->label('إلى')
                ->native(false)
                ->displayFormat('F Y')
                ->afterOrEqual('started_on')
                ->helperText('اتركه فارغاً إن كان التعاون مستمراً.'),
            Translatable::make('description', 'وصف', fn ($name) => Textarea::make($name)->rows(2)->maxLength(300)),
            SpatieMediaLibraryFileUpload::make('logo')
                ->label('شعار الجهة')
                ->collection('logo')
                ->image()
                ->maxSize(2048)
                ->helperText('بعد موافقة الجهة على ظهور اسمها وشعارها.')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')->label('')->collection('logo')->conversion('sm')->imageHeight(36),
                TextColumn::make('organization')->label('الجهة')->weight('medium')->description(fn (Experience $record) => $record->role),
                TextColumn::make('period')->label('الفترة')->state(fn (Experience $record) => $record->period())->badge()
                    ->color(fn (Experience $record) => $record->isCurrent() ? 'primary' : 'gray'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageExperiences::route('/')];
    }
}
