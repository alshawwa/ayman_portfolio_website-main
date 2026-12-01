<?php

namespace Tests\Feature;

use App\Enums\EquipmentKind;
use App\Enums\WorkKind;
use App\Enums\WorkStatus;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use App\Models\Work;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ContentSeeder::class);
    }

    private function work(array $attributes = []): Work
    {
        return Work::create([
            'category_id' => Category::where('slug', 'charity')->value('id'),
            'title' => ['ar' => 'حملة إغاثية', 'en' => 'Relief campaign'],
            'kind' => WorkKind::Photo,
            'media_alt' => ['ar' => 'متطوعون يوزعون طروداً'],
            'status' => WorkStatus::Published,
            ...$attributes,
        ]);
    }

    public static function pages(): array
    {
        return [
            'home ar' => ['/', 'ar', 'rtl'],
            'home en' => ['/en', 'en', 'ltr'],
            'portfolio ar' => ['/portfolio', 'ar', 'rtl'],
            'portfolio en' => ['/en/portfolio', 'en', 'ltr'],
            'root category' => ['/portfolio/photography', 'ar', 'rtl'],
            'sub category' => ['/en/portfolio/photography/charity', 'en', 'ltr'],
        ];
    }

    #[DataProvider('pages')]
    public function test_pages_render_with_language_and_direction(string $url, string $lang, string $dir): void
    {
        $this->work();

        $this->get($url)
            ->assertOk()
            ->assertSee("<html lang=\"{$lang}\" dir=\"{$dir}\">", false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('hreflang="x-default"', false)
            ->assertSee('application/ld+json', false);
    }

    public function test_home_has_person_schema_and_single_h1(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('"@type":"Person"', $html);
        $this->assertStringContainsString('"addressLocality":"خانيونس"', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
    }

    public function test_home_section_numbers_stay_sequential_when_a_section_is_empty(): void
    {
        $this->assertSame(['02', '03', '04', '05'], $this->sectionNumbers());

        Equipment::create(['name' => 'Sony A7 IV', 'kind' => EquipmentKind::Shooting]);

        $this->assertSame(['02', '03', '04', '05', '06'], $this->sectionNumbers());
    }

    /** @return list<string> The outlined section numbers on the home page, in document order. */
    private function sectionNumbers(): array
    {
        preg_match_all('/class="slate-number[^"]*"[^>]*>(\d+)</', $this->get('/')->assertOk()->getContent(), $matches);

        return $matches[1];
    }

    public function test_work_page_resolves_nested_path_with_schema(): void
    {
        $work = $this->work(['slug' => 'relief-campaign']);

        $this->get('/portfolio/photography/charity/relief-campaign')
            ->assertOk()
            ->assertSee('حملة إغاثية')
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('hreflang="en" href="'.url('/en/portfolio/photography/charity/relief-campaign').'"', false);

        $this->assertSame(url('/en/portfolio/photography/charity/relief-campaign'), $work->url('en'));
    }

    public function test_work_under_wrong_category_is_not_found(): void
    {
        $this->work(['slug' => 'relief-campaign']);

        $this->get('/portfolio/photography/events/relief-campaign')->assertNotFound();
    }

    public function test_drafts_are_hidden_from_visitors_but_previewable_by_admin(): void
    {
        $this->work(['slug' => 'draft-work', 'status' => WorkStatus::Draft]);
        $url = '/portfolio/photography/charity/draft-work';

        $this->get($url)->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get($url)
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_video_work_lazy_loads_the_player(): void
    {
        $this->work([
            'slug' => 'promo',
            'kind' => WorkKind::Video,
            'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'video_duration' => 134,
        ]);

        $this->get('/portfolio/photography/charity/promo')
            ->assertOk()
            ->assertSee('"@type":"VideoObject"', false)
            ->assertSee('"duration":"PT134S"', false)
            ->assertSee('i.ytimg.com/vi/dQw4w9WgXcQ', false)
            ->assertDontSee('<iframe src=', false);
    }

    public function test_sitemap_lists_both_languages_and_updates_on_publish(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('relief-campaign');

        $this->work(['slug' => 'relief-campaign']);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(url('/portfolio/photography/charity/relief-campaign'), false)
            ->assertSee(url('/en/portfolio/photography/charity/relief-campaign'), false)
            ->assertSee('hreflang="en"', false);
    }

    public function test_uploaded_images_get_webp_renditions_and_intrinsic_size(): void
    {
        Storage::fake('public');
        $work = $this->work(['slug' => 'gallery']);

        $media = $work->addMedia(UploadedFile::fake()->image('relief.jpg', 2400, 1600))->toMediaCollection('gallery');
        $work->addMedia(UploadedFile::fake()->image('relief-2.jpg', 800, 1200))->toMediaCollection('gallery');

        $this->assertSame([2400, 1600], [$media->getCustomProperty('width'), $media->getCustomProperty('height')]);
        Storage::disk('public')->assertExists($media->getPathRelativeToRoot('sm'));
        $this->assertStringEndsWith('.webp', $media->getUrl('lg'));

        $this->get('/portfolio/photography/charity/gallery')
            ->assertOk()
            ->assertSee('width="2400" height="1600"', false)
            ->assertSee('480w, ', false)
            ->assertSee('1920w', false)
            ->assertSee('متطوعون يوزعون طروداً (2)', false); // alt text for later images is numbered
    }

    public function test_unknown_paths_return_localized_404(): void
    {
        $this->get('/portfolio/nope')->assertNotFound()->assertSee('هذه اللقطة غير موجودة');
        $this->get('/en/portfolio/nope')->assertNotFound()->assertSee('This shot doesn’t exist');
    }
}
