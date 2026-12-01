<?php

namespace App\Filament\Pages;

use App\Filament\NavigationGroup;
use App\Filament\Support\Translatable;
use App\Models\Profile;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * The single profile row: identity, hero photo, contact details and site-wide SEO.
 *
 * @property-read Schema $form
 */
class ManageProfile extends Page
{
    protected static ?string $title = 'الملف الشخصي و SEO';

    protected static ?string $navigationLabel = 'الملف الشخصي';

    protected static ?string $slug = 'profile-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Settings;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public Profile $profile;

    public function mount(): void
    {
        $this->profile = Profile::firstOrCreate([], ['name' => ['ar' => 'أيمن الفرع'], 'title' => ['ar' => 'مصوّر ومونتير']]);
        $this->form->fill($this->profile->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->model($this->profile)
            ->statePath('data')
            ->components([
                Tabs::make()->persistTabInQueryString()->tabs([
                    Tab::make('الهوية')->icon(Heroicon::OutlinedIdentification)->schema([
                        Translatable::make('name', 'الاسم', fn ($name) => TextInput::make($name)->maxLength(80), required: true),
                        Translatable::make('title', 'المسمى', fn ($name) => TextInput::make($name)->maxLength(80), required: true),
                        Translatable::make('headline', 'عنوان الواجهة', fn ($name) => Textarea::make($name)->rows(2)->maxLength(120)
                            ->helperText('ضع الكلمة المميزة بين نجمتين لتظهر بالبرتقالي: *وأُتقن*')),
                        Translatable::make('bio', 'النبذة', fn ($name) => Textarea::make($name)->rows(4)->maxLength(600)),
                        Translatable::make('location', 'الموقع', fn ($name) => TextInput::make($name)->maxLength(80)),
                        TextInput::make('career_started_year')
                            ->label('سنة بداية العمل')
                            ->numeric()
                            ->minValue(1990)
                            ->maxValue(now()->year)
                            ->helperText('تُحسب منها «سنوات الخبرة» تلقائياً.'),
                    ]),

                    Tab::make('كيف أعمل والتدريب')->icon(Heroicon::OutlinedSparkles)->schema([
                        Translatable::make('traits', 'الصفات', fn ($name) => TagsInput::make($name)->reorderable()
                            ->helperText('اكتب الصفة واضغط Enter.')),
                        Translatable::make('training', 'التدريب والشهادات', fn ($name) => Textarea::make($name)->rows(2)->maxLength(300)),
                    ]),

                    Tab::make('الصور')->icon(Heroicon::OutlinedPhoto)->columns(2)->schema([
                        SpatieMediaLibraryFileUpload::make('hero')
                            ->label('صورة الواجهة (Hero)')
                            ->helperText('صورة عمودية 4:5 بالكاميرا واللابتوب، بإضاءة جانبية.')
                            ->collection('hero')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions(['4:5'])
                            ->maxSize(15 * 1024),
                        SpatieMediaLibraryFileUpload::make('og_image')
                            ->label('صورة المشاركة')
                            ->helperText('تظهر عند مشاركة رابط الموقع على واتساب وفيسبوك. 1200×630.')
                            ->collection('og_image')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions(['1.91:1'])
                            ->maxSize(10 * 1024),
                    ]),

                    Tab::make('التواصل')->icon(Heroicon::OutlinedChatBubbleLeftRight)->columns(2)->schema([
                        TextInput::make('whatsapp')->label('واتساب')->tel()->placeholder('+972 59-000-0000')->extraInputAttributes(['dir' => 'ltr']),
                        TextInput::make('instagram')->label('إنستغرام')->placeholder('@username')->prefix('@')
                            ->formatStateUsing(fn (?string $state) => ltrim((string) $state, '@'))
                            ->dehydrateStateUsing(fn (?string $state) => $state ? '@'.ltrim($state, '@') : null)
                            ->extraInputAttributes(['dir' => 'ltr']),
                        TextInput::make('email')->label('البريد الإلكتروني')->email()
                            ->helperText('تصل إليه إشعارات رسائل الموقع.')
                            ->extraInputAttributes(['dir' => 'ltr']),
                        TagsInput::make('social_links')
                            ->label('روابط حسابات أخرى')
                            ->placeholder('https://...')
                            ->nestedRecursiveRules(['url'])
                            ->helperText('YouTube، Behance، Facebook... تساعد Google على ربط الحسابات بك.'),
                    ]),

                    Tab::make('SEO')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                        Translatable::make('seo_title', 'عنوان الموقع في Google', fn ($name) => TextInput::make($name)->maxLength(70)),
                        Translatable::make('seo_description', 'وصف الموقع في Google', fn ($name) => Textarea::make($name)->rows(3)->maxLength(160)),
                    ]),
                ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('حفظ')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $this->profile->update($this->form->getState());
        $this->form->saveRelationships();

        Notification::make()->success()->title('تم الحفظ')->send();
    }
}
