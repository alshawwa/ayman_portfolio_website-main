<?php

namespace Database\Seeders;

use App\Enums\EquipmentKind;
use App\Enums\WorkKind;
use App\Enums\WorkStatus;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Tool;
use App\Models\Work;
use Illuminate\Database\Seeder;

/**
 * Local-only placeholder content (works, gear, tools) so every section can be reviewed
 * before Ayman's real content arrives. Never runs in production.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->works();
        $this->equipment();
        $this->tools();
    }

    private function works(): void
    {
        $leaves = Category::whereDoesntHave('children')->get();

        foreach ($leaves as $category) {
            foreach (range(1, 3) as $n) {
                $isVideo = $category->slug !== 'charity' && $n === 1;

                Work::firstOrCreate(['slug' => "{$category->slug}-demo-{$n}"], [
                    'category_id' => $category->id,
                    'title' => [
                        'ar' => "{$category->translate('name', 'ar')} — عمل تجريبي {$n}",
                        'en' => "{$category->translate('name', 'en')} — demo work {$n}",
                    ],
                    'client' => ['ar' => 'جهة تجريبية', 'en' => 'Demo client'],
                    'description' => [
                        'ar' => 'وصف تجريبي: الجهة، المناسبة، وما قام به أيمن من تصوير ومونتاج وتصحيح ألوان.',
                        'en' => 'Demo description: the client, the occasion, and what Ayman did on shoot and in the edit.',
                    ],
                    'kind' => $isVideo ? WorkKind::Video : WorkKind::Photo,
                    'video_duration' => $isVideo ? 134 : null,
                    'produced_on' => now()->subMonths($n * 2),
                    'is_featured' => $n === 1,
                    'status' => WorkStatus::Published,
                    'published_at' => now()->subDays($n),
                ]);
            }
        }
    }

    private function equipment(): void
    {
        $items = [
            [EquipmentKind::Shooting, 'Sony A7 IV', 'Sony', 'كاميرا Full-frame بدقة 33 ميغابكسل وفيديو 4K', 'Full-frame 33MP, 4K video'],
            [EquipmentKind::Shooting, '24–70mm f/2.8', 'Sigma', 'عدسة زووم أساسية للفعاليات', 'Workhorse zoom for events'],
            [EquipmentKind::Shooting, 'RS 3 Gimbal', 'DJI', 'مثبّت حركة للقطات السلسة', 'Stabilizer for smooth moves'],
            [EquipmentKind::Shooting, 'Wireless GO II', 'RØDE', 'ميكروفون لاسلكي للمقابلات', 'Wireless mic for interviews'],
            [EquipmentKind::Editing, 'MacBook Pro M3', 'Apple', 'جهاز المونتاج الرئيسي', 'Main editing machine'],
            [EquipmentKind::Editing, 'ProArt 27″', 'ASUS', 'شاشة معايرة لتصحيح الألوان', 'Calibrated grading monitor'],
            [EquipmentKind::Editing, 'MDR-7506', 'Sony', 'سماعات مراقبة لدمج الصوت', 'Monitoring headphones for the mix'],
        ];

        foreach ($items as $sort => [$kind, $name, $brand, $ar, $en]) {
            Equipment::firstOrCreate(['name' => $name], [
                'kind' => $kind,
                'brand' => $brand,
                'specs' => ['ar' => $ar, 'en' => $en],
                'sort' => $sort,
            ]);
        }
    }

    private function tools(): void
    {
        $names = ['Premiere Pro', 'After Effects', 'DaVinci Resolve', 'Photoshop', 'Lightroom', 'Audition'];

        foreach ($names as $sort => $name) {
            Tool::firstOrCreate(['name' => $name], ['sort' => $sort]);
        }
    }
}
