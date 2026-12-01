<?php

namespace App\Filament\Resources\Works\Schemas;

use App\Enums\WorkKind;
use App\Enums\WorkStatus;
use App\Filament\Support\Translatable;
use App\Support\CategoryTree;
use App\Support\VideoEmbed;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class WorkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    self::detailsSection(),
                    self::mediaSection(),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    self::publishingSection(),
                    self::seoSection(),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    private static function detailsSection(): Section
    {
        return Section::make('بيانات العمل')
            ->columns(2)
            ->schema([
                Translatable::make('title', 'العنوان', fn ($name) => TextInput::make($name)->maxLength(160), required: true),

                Select::make('category_id')
                    ->label('الفئة')
                    ->options(fn (CategoryTree $tree) => $tree->flatten()->mapWithKeys(fn ($node) => [
                        $node['category']->id => str_repeat('— ', $node['depth']).$node['category']->name,
                    ]))
                    ->required()
                    ->searchable(),

                ToggleButtons::make('kind')
                    ->label('النوع')
                    ->options(WorkKind::class)
                    ->icons([WorkKind::Photo->value => 'heroicon-o-photo', WorkKind::Video->value => 'heroicon-o-play-circle'])
                    ->default(WorkKind::Photo)
                    ->inline()
                    ->live()
                    ->required(),

                Translatable::make('client', 'الجهة', fn ($name) => TextInput::make($name)->maxLength(160)),

                DatePicker::make('produced_on')
                    ->label('تاريخ العمل')
                    ->native(false)
                    ->displayFormat('F Y')
                    ->maxDate(now()),

                Translatable::make('description', 'الوصف', fn ($name) => Textarea::make($name)->rows(4)->maxLength(2000)
                    ->helperText('الجهة، المناسبة، وما قمت به. يقرؤه Google ويظهر تحت العمل.')),
            ]);
    }

    private static function mediaSection(): Section
    {
        return Section::make('الوسائط')
            ->columns(2)
            ->schema([
                TextInput::make('video_url')
                    ->label('رابط الفيديو')
                    ->url()
                    ->placeholder('https://www.youtube.com/watch?v=...')
                    ->helperText('YouTube أو Vimeo. الفيديو لا يُرفع على الموقع ولا يُحمَّل المشغّل إلا عند الضغط على تشغيل.')
                    ->extraInputAttributes(['dir' => 'ltr'])
                    ->visible(fn (Get $get) => self::isKind($get, WorkKind::Video))
                    ->required(fn (Get $get) => self::isKind($get, WorkKind::Video))
                    ->rule(fn () => function (string $attribute, mixed $value, Closure $fail) {
                        if ($value && ! VideoEmbed::fromUrl($value)) {
                            $fail('الرابط يجب أن يكون من YouTube أو Vimeo.');
                        }
                    }),

                TextInput::make('video_duration')
                    ->label('مدة الفيديو')
                    ->placeholder('02:14')
                    ->helperText('دقائق:ثواني')
                    ->regex('/^(\d{1,2}:)?\d{1,2}:\d{2}$/')
                    ->extraInputAttributes(['dir' => 'ltr'])
                    ->formatStateUsing(fn (?int $state) => $state ? gmdate($state >= 3600 ? 'H:i:s' : 'i:s', $state) : null)
                    ->dehydrateStateUsing(fn (?string $state) => $state ? self::toSeconds($state) : null)
                    ->visible(fn (Get $get) => self::isKind($get, WorkKind::Video)),

                SpatieMediaLibraryFileUpload::make('gallery')
                    ->label('الصور')
                    ->collection('gallery')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->image()
                    ->maxSize(15 * 1024)
                    ->maxFiles(40)
                    ->panelLayout('grid')
                    ->helperText('اسحب الصور هنا. أول صورة هي الرئيسية، ويمكنك إعادة ترتيبها بالسحب.')
                    ->visible(fn (Get $get) => self::isKind($get, WorkKind::Photo))
                    ->required(fn (Get $get) => self::isKind($get, WorkKind::Photo))
                    ->columnSpanFull(),

                SpatieMediaLibraryFileUpload::make('cover')
                    ->label('صورة الغلاف (اختياري)')
                    ->collection('cover')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions(['4:3', '16:9'])
                    ->maxSize(15 * 1024)
                    ->helperText(fn (Get $get) => self::isKind($get, WorkKind::Video)
                        ? 'إن لم تُرفع صورة تُستخدم الصورة المصغّرة من YouTube.'
                        : 'إن لم تُرفع تُستخدم أول صورة من المعرض.')
                    ->columnSpanFull(),

                Translatable::make('media_alt', 'وصف الصور (نص بديل)', fn ($name) => TextInput::make($name)->maxLength(160)
                    ->helperText('جملة تصف ما في الصور، لمحركات البحث وقارئات الشاشة. مثال: متطوعون يوزعون طروداً غذائية في خانيونس.'),
                    required: true),
            ]);
    }

    private static function publishingSection(): Section
    {
        return Section::make('النشر')
            ->schema([
                ToggleButtons::make('status')
                    ->label('الحالة')
                    ->options(WorkStatus::class)
                    ->default(WorkStatus::Draft)
                    ->inline()
                    ->required(),

                Toggle::make('is_featured')
                    ->label('عمل مميز')
                    ->helperText('يظهر أولاً في الرئيسية وصفحات الفئات.'),

                DateTimePicker::make('published_at')
                    ->label('تاريخ النشر')
                    ->native(false)
                    ->helperText('يُضبط تلقائياً عند النشر. تاريخ مستقبلي يعني نشراً مجدولاً.'),
            ]);
    }

    private static function seoSection(): Section
    {
        return Section::make('محركات البحث (SEO)')
            ->description('تتعبأ تلقائياً من العنوان والوصف. عدّلها فقط عند الحاجة.')
            ->collapsible()
            ->collapsed(fn (string $operation) => $operation === 'create')
            ->schema([
                TextInput::make('slug')
                    ->label('الرابط (slug)')
                    ->helperText('حروف لاتينية صغيرة وأرقام وشرطات. يُنشأ تلقائياً إن تُرك فارغاً.')
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                    ->unique(ignoreRecord: true)
                    ->maxLength(160)
                    ->extraInputAttributes(['dir' => 'ltr']),

                TextInput::make('seo_title.ar')->label('عنوان Google (عربي)')->maxLength(70),
                TextInput::make('seo_title.en')->label('عنوان Google (English)')->maxLength(70)->extraInputAttributes(['dir' => 'ltr']),
                Textarea::make('seo_description.ar')->label('وصف Google (عربي)')->rows(3)->maxLength(160),
                Textarea::make('seo_description.en')->label('وصف Google (English)')->rows(3)->maxLength(160)->extraInputAttributes(['dir' => 'ltr']),
            ]);
    }

    private static function isKind(Get $get, WorkKind $kind): bool
    {
        $state = $get('kind');

        return ($state instanceof WorkKind ? $state : WorkKind::tryFrom((string) $state)) === $kind;
    }

    /** "1:02:14" / "02:14" → seconds. */
    private static function toSeconds(string $timecode): int
    {
        return collect(explode(':', $timecode))->reduce(fn (int $total, string $part) => $total * 60 + (int) $part, 0);
    }
}
