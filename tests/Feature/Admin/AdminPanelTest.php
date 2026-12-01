<?php

namespace Tests\Feature\Admin;

use App\Enums\WorkKind;
use App\Enums\WorkStatus;
use App\Filament\Pages\ManageProfile;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Works\Pages\CreateWork;
use App\Filament\Resources\Works\Pages\EditWork;
use App\Models\Category;
use App\Models\Message;
use App\Models\Profile;
use App\Models\User;
use App\Models\Work;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ContentSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public static function adminPages(): array
    {
        return [
            ['/admin'],
            ['/admin/works'],
            ['/admin/works/create'],
            ['/admin/categories'],
            ['/admin/categories/create'],
            ['/admin/skills'],
            ['/admin/tools'],
            ['/admin/equipment'],
            ['/admin/experiences'],
            ['/admin/messages'],
            ['/admin/profile-settings'],
        ];
    }

    #[DataProvider('adminPages')]
    public function test_admin_page_renders(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        auth()->logout();

        $this->get('/admin/works')->assertRedirect('/admin/login');
    }

    public function test_create_video_work_with_bilingual_fields(): void
    {
        $category = Category::where('slug', 'promos')->firstOrFail();

        Livewire::test(CreateWork::class)
            ->fillForm([
                'title' => ['ar' => 'فيديو تعريفي', 'en' => 'Promo Film'],
                'category_id' => $category->id,
                'kind' => WorkKind::Video->value,
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'video_duration' => '02:14',
                'media_alt' => ['ar' => 'لقطة من الفيديو'],
                'status' => WorkStatus::Published->value,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $work = Work::sole();
        $this->assertSame(['ar' => 'فيديو تعريفي', 'en' => 'Promo Film'], $work->translations('title'));
        $this->assertSame('promo-film', $work->slug);
        $this->assertSame(134, $work->video_duration);
        $this->assertNotNull($work->published_at);
        $this->assertTrue($work->isPublished());
    }

    public function test_video_work_rejects_unsupported_links(): void
    {
        Livewire::test(CreateWork::class)
            ->fillForm([
                'title' => ['ar' => 'فيديو'],
                'category_id' => Category::value('id'),
                'kind' => WorkKind::Video->value,
                'video_url' => 'https://example.com/video.mp4',
                'media_alt' => ['ar' => 'وصف'],
            ])
            ->call('create')
            ->assertHasFormErrors(['video_url']);
    }

    public function test_photo_work_requires_images(): void
    {
        Livewire::test(CreateWork::class)
            ->fillForm([
                'title' => ['ar' => 'صور'],
                'category_id' => Category::value('id'),
                'kind' => WorkKind::Photo->value,
                'media_alt' => ['ar' => 'وصف'],
            ])
            ->call('create')
            ->assertHasFormErrors(['gallery']);
    }

    public function test_edit_work_page_loads_existing_translations(): void
    {
        $work = Work::create([
            'category_id' => Category::value('id'),
            'title' => ['ar' => 'عمل', 'en' => 'Work'],
            'kind' => WorkKind::Video,
            'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'status' => WorkStatus::Draft,
        ]);

        Livewire::test(EditWork::class, ['record' => $work->getRouteKey()])
            ->assertSchemaStateSet(['title' => ['ar' => 'عمل', 'en' => 'Work']]);
    }

    public function test_category_slug_is_unique_per_parent_only(): void
    {
        $photography = Category::where('slug', 'photography')->firstOrFail();
        $video = Category::where('slug', 'video')->firstOrFail();

        Livewire::test(CreateCategory::class)
            ->fillForm(['name' => ['ar' => 'فعاليات'], 'parent_id' => $photography->id, 'slug' => 'events'])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);

        Livewire::test(CreateCategory::class)
            ->fillForm(['name' => ['ar' => 'فعاليات'], 'parent_id' => $video->id, 'slug' => 'events'])
            ->call('create')
            ->assertHasNoFormErrors();
    }

    public function test_category_with_works_cannot_be_deleted(): void
    {
        $category = Category::where('slug', 'charity')->firstOrFail();
        Work::create(['category_id' => $category->id, 'title' => ['ar' => 'عمل'], 'kind' => WorkKind::Photo]);

        Livewire::test(EditCategory::class, ['record' => $category->getRouteKey()])
            ->assertActionHidden('delete');
    }

    public function test_viewing_a_message_marks_it_read(): void
    {
        $message = Message::create([
            'name' => 'زائر', 'phone' => '0590000000', 'request_type' => 'video', 'body' => 'مرحبا', 'locale' => 'ar',
        ]);

        $this->get("/admin/messages/{$message->id}")->assertOk()->assertSee('مرحبا');

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_profile_settings_save(): void
    {
        Livewire::test(ManageProfile::class)
            ->fillForm(['whatsapp' => '+972 59 111 2222', 'instagram' => 'ayman', 'traits' => ['ar' => ['منظّم'], 'en' => ['Organized']]])
            ->call('save')
            ->assertHasNoFormErrors();

        $profile = Profile::first();
        $this->assertSame('+972 59 111 2222', $profile->whatsapp);
        $this->assertSame('@ayman', $profile->instagram);
        $this->assertSame(['منظّم'], $profile->translate('traits', 'ar'));
    }
}
