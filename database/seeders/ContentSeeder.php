<?php

namespace Database\Seeders;

use App\Enums\SkillIcon;
use App\Models\Category;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\Database\Seeder;

/**
 * Initial content taken from Ayman's CV (see the project brief). Everything is editable from /admin.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->profile();
        $this->skills();
        $this->categories();
        $this->experiences();
    }

    private function profile(): void
    {
        Profile::updateOrCreate(['id' => 1], [
            'name' => ['ar' => 'أيمن الفرع', 'en' => 'Ayman Al-Ferea'],
            'title' => ['ar' => 'مصوّر ومونتير', 'en' => 'Photographer & Video Editor'],
            'headline' => ['ar' => "أصوّر اللحظة،\n*وأُتقن* حكايتها", 'en' => "Capture it. Cut it.\n*Tell it.*"],
            'bio' => [
                'ar' => 'أيمن الفرع، مصوّر ومونتير يحوّل المشاهد إلى قصص مؤثرة. أوثّق عمل المؤسسات والفعاليات بعدسة صادقة، وأُكمل الحكاية في المونتاج وتصحيح الألوان والموشن جرافيك.',
                'en' => 'Ayman Al-Ferea is a photographer and video editor who turns moments into moving stories. I document the work of organizations and events with an honest lens, then finish the story in the edit, the color grade and motion graphics.',
            ],
            'location' => ['ar' => 'خانيونس، قطاع غزة', 'en' => 'Khan Younis, Gaza'],
            'traits' => [
                'ar' => ['أعمل تحت الضغط', 'ألتزم بالمواعيد', 'أعمل ضمن فريق', 'منظّم', 'أتقبّل النقد', 'مرن'],
                'en' => ['Works under pressure', 'Meets deadlines', 'Team player', 'Organized', 'Open to feedback', 'Flexible'],
            ],
            'training' => [
                'ar' => 'دبلوم وسائط متعددة (2023) · تصميم جرافيك ومونتاج، Tecbox (2022) · ICDL (2021)',
                'en' => 'Multimedia diploma (2023) · Graphic design & video editing, Tecbox (2022) · ICDL (2021)',
            ],
            'career_started_year' => 2021,
            'whatsapp' => '+972 59-538-7141',
            'instagram' => '@ayman0_0d',
            'seo_title' => [
                'ar' => 'أيمن الفرع | مصور ومونتير في خانيونس، قطاع غزة',
                'en' => 'Ayman Al-Ferea | Photographer & Video Editor in Khan Younis, Gaza',
            ],
            'seo_description' => [
                'ar' => 'مصوّر ومونتير في خانيونس، قطاع غزة منذ 2021: تصوير مؤسسات خيرية وفعاليات وحفلات، مونتاج فيديوهات تعريفية، موشن جرافيك وفويس أوفر.',
                'en' => 'Photographer and video editor in Khan Younis, Gaza since 2021: charity, event and celebration photography, promo video editing, motion graphics and voice over.',
            ],
        ]);
    }

    private function skills(): void
    {
        $skills = [
            [SkillIcon::Sparkles, 'فيديو ومحتوى بالذكاء الاصطناعي', 'AI video & content', 'توظيف أدوات الذكاء الاصطناعي في إنتاج الفيديو والمحتوى.', 'Using AI tools to produce video and content.'],
            [SkillIcon::Script, 'السيناريو والستوري بورد', 'Script & storyboard', 'بناء الفكرة وكتابة السيناريو قبل التصوير.', 'Shaping the idea and writing the script before the shoot.'],
            [SkillIcon::Cut, 'مونتاج سريع واحترافي', 'Fast, professional editing', 'إيقاع محكم وتسليم في الموعد.', 'Tight pacing, delivered on time.'],
            [SkillIcon::Color, 'تصحيح الألوان', 'Color grading', 'تدرّج سينمائي موحّد لكل اللقطات.', 'A consistent cinematic grade across every shot.'],
            [SkillIcon::Audio, 'دمج الصوت والمؤثرات', 'Sound & effects mixing', 'صوت نظيف ومؤثرات تخدم القصة.', 'Clean audio and effects that serve the story.'],
            [SkillIcon::Mic, 'فويس أوفر', 'Voice over', 'تعليق صوتي عربي للفيديوهات التعريفية.', 'Arabic voice over for promo videos.'],
            [SkillIcon::Motion, 'موشن جرافيك', 'Motion graphics', 'رسوم متحركة توضح الفكرة وتشد الانتباه.', 'Animation that explains and holds attention.'],
            [SkillIcon::Design, 'تصميم جرافيك', 'Graphic design', 'تصاميم للحملات ووسائل التواصل.', 'Designs for campaigns and social media.'],
        ];

        foreach ($skills as $sort => [$icon, $ar, $en, $descAr, $descEn]) {
            Skill::updateOrCreate(['sort' => $sort], [
                'icon' => $icon,
                'title' => ['ar' => $ar, 'en' => $en],
                'description' => ['ar' => $descAr, 'en' => $descEn],
            ]);
        }
    }

    private function categories(): void
    {
        // slug => [ar, en, children]
        $tree = [
            'photography' => ['التصوير', 'Photography', [
                'charity' => ['مؤسسات خيرية', 'Charity organizations'],
                'events' => ['فعاليات', 'Events'],
                'celebrations' => ['حفلات', 'Celebrations'],
                'workshops' => ['ورش عمل', 'Workshops'],
                'portraits' => ['بورتريه', 'Portraits'],
            ]],
            'video' => ['المونتاج والفيديو', 'Video editing', [
                'promos' => ['فيديوهات تعريفية للمؤسسات', 'Organization promos'],
                'event-coverage' => ['تغطية فعاليات', 'Event coverage'],
                'human-stories' => ['قصص وحالات إنسانية', 'Human stories'],
                'campaigns' => ['إعلانات وحملات', 'Ads & campaigns'],
            ]],
            'motion-graphics' => ['موشن جرافيك', 'Motion graphics', []],
            'graphic-design' => ['تصميم جرافيك', 'Graphic design', []],
            'voice-over' => ['فويس أوفر', 'Voice over', []],
            'ai-video' => ['فيديو بالذكاء الاصطناعي', 'AI video', []],
        ];

        $sort = 0;
        foreach ($tree as $slug => [$ar, $en, $children]) {
            $parent = Category::updateOrCreate(['parent_id' => null, 'slug' => $slug], [
                'name' => ['ar' => $ar, 'en' => $en],
                'sort' => $sort++,
            ]);

            foreach (array_keys($children) as $i => $childSlug) {
                [$childAr, $childEn] = $children[$childSlug];
                Category::updateOrCreate(['parent_id' => $parent->id, 'slug' => $childSlug], [
                    'name' => ['ar' => $childAr, 'en' => $childEn],
                    'sort' => $i,
                ]);
            }
        }
    }

    private function experiences(): void
    {
        // Dates other than SKT Welfare are placeholders until Ayman confirms them.
        $experiences = [
            ['SKT Welfare', 'SKT Welfare', '2025-01-01', null],
            ['جمعية نور الحياة للمرأة والطفل', 'Noor Al-Hayat for Women & Children', '2025-01-01', '2026-01-01'],
            ['جمعية سنابل', 'Sanabel Association', '2024-01-01', '2025-01-01'],
            ['الجمعية الإسلامية', 'Islamic Society', '2023-01-01', '2024-01-01'],
            ['الرباط الوطني', 'Al-Rebat Al-Watani', '2023-01-01', '2024-01-01'],
            ['جمعية وجدان الخيرية', 'Wejdan Charity', '2022-01-01', '2023-01-01'],
            ['استوديو جمال للتصوير والموشن جرافيك', 'Jamal Studio for Photography & Motion', '2021-01-01', '2023-01-01'],
            ['مركز الوفاء للتصوير والمونتاج', 'Al-Wafa Photography & Editing Center', '2021-01-01', '2022-01-01'],
        ];

        foreach ($experiences as [$ar, $en, $start, $end]) {
            Experience::updateOrCreate(['organization->en' => $en], [
                'organization' => ['ar' => $ar, 'en' => $en],
                'role' => ['ar' => 'تصوير ومونتاج', 'en' => 'Photography & editing'],
                'started_on' => $start,
                'ended_on' => $end,
            ]);
        }
    }
}
