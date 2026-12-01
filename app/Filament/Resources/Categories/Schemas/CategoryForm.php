<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Support\Translatable;
use App\Models\Category;
use App\Support\CategoryTree;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class CategoryForm
{
    /** Root + two levels (e.g. Photography › Charity › Ramadan campaigns). */
    private const MAX_DEPTH = 3;

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('الفئة')
                    ->columns(2)
                    ->schema([
                        Translatable::make('name', 'الاسم', fn ($name) => TextInput::make($name)->maxLength(100)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Get $get, Set $set, string $operation) use ($name) {
                                // Suggest a slug from the English name while creating.
                                if ($operation === 'create' && str_ends_with($name, '.en') && blank($get('slug'))) {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }), required: true),

                        Select::make('parent_id')
                            ->label('الفئة الأب')
                            ->placeholder('— فئة رئيسية —')
                            ->options(fn (CategoryTree $tree, ?Category $record) => self::parentOptions($tree, $record))
                            ->live(),

                        TextInput::make('slug')
                            ->label('الرابط (slug)')
                            ->helperText('يظهر في رابط الصفحة، مثال: charity')
                            ->required()
                            ->maxLength(120)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('parent_id', $get('parent_id')))
                            ->extraInputAttributes(['dir' => 'ltr']),

                        Translatable::make('intro', 'النص التعريفي', fn ($name) => Textarea::make($name)->rows(5)->maxLength(1500)
                            ->helperText('80 إلى 150 كلمة تظهر أعلى صفحة الفئة وتساعد في الظهور على Google.')),

                        SpatieMediaLibraryFileUpload::make('cover')
                            ->label('صورة الغلاف')
                            ->collection('cover')
                            ->image()
                            ->imageEditor()
                            ->maxSize(15 * 1024)
                            ->columnSpanFull(),
                    ]),

                Section::make('محركات البحث (SEO)')
                    ->description('تُبنى تلقائياً من الاسم والنص التعريفي إن تُركت فارغة.')
                    ->collapsible()
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        Translatable::make('seo_title', 'عنوان Google', fn ($name) => TextInput::make($name)->maxLength(70)),
                        Translatable::make('seo_description', 'وصف Google', fn ($name) => Textarea::make($name)->rows(3)->maxLength(160)),
                    ]),
            ]);
    }

    /** Any category that leaves room for a child, except the record itself and its descendants. */
    private static function parentOptions(CategoryTree $tree, ?Category $record): array
    {
        $excluded = $record ? $tree->subtreeIds($record->id) : [];

        return $tree->flatten()
            ->filter(fn ($node) => $node['depth'] < self::MAX_DEPTH - 1 && ! in_array($node['category']->id, $excluded, true))
            ->mapWithKeys(fn ($node) => [$node['category']->id => str_repeat('— ', $node['depth']).$node['category']->name])
            ->all();
    }
}
