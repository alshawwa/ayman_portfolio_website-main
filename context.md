# context.md — سياق المشروع

> يقرؤه الـ AI (وأي مطوّر جديد) **في بداية كل جلسة** قبل أي تعديل.
> يحوي ما هو ثابت وصحيح الآن. عند تغيّر شيء هنا، حدّث الملف في نفس الـ commit.
> آخر تحديث: 2026-10-12

---

## ما هو المشروع

موقع Portfolio لأيمن الفرع، مصوّر ومونتير في خانيونس، قطاع غزة. واجهة عامة ثنائية اللغة + لوحة تحكم يديرها أيمن بنفسه.
المرجع الأصلي للمتطلبات والهوية: `app_prompt.md`. الخطة والحالة: `plan.md`. قواعد العمل: `agent_rules.md`.

## التقنيات والإصدارات المثبّتة

| الحزمة | الإصدار |
|---|---|
| PHP | 8.4 (مثبّت عبر winget، **ليس** PHP تبع XAMPP) |
| laravel/framework | 13.35 |
| filament/filament | 5.10 |
| spatie/laravel-medialibrary | 11.23 |
| spatie/laravel-sitemap | 8.2 |
| tailwindcss | 4 (عبر `@tailwindcss/vite`) |
| alpinejs | 3 |
| vite | 8 |
| قاعدة البيانات | MariaDB 10.4 من XAMPP (`DB_CONNECTION=mariadb`) |
| الاختبارات | PHPUnit 12 (SQLite في الذاكرة افتراضياً) |

## التشغيل

```bash
# XAMPP Control Panel → Start بجانب MySQL
php artisan serve          # http://localhost:8000 · اللوحة /admin
npm run dev                # فقط أثناء تعديل CSS/JS
php artisan test           # الاختبارات
vendor/bin/pint --dirty    # تنسيق الكود
```

قاعدة البيانات: `ayman_portfolio` بمستخدم خاص `ayman_portfolio` (كلمة السر في `.env`). قاعدة الاختبار على MySQL: `ayman_portfolio_test`.
حساب المدير: `ADMIN_EMAIL` / `ADMIN_PASSWORD` في `.env`.

## خريطة الكود

```
app/
├─ Enums/                      WorkKind, WorkStatus, EquipmentKind, RequestType, SkillIcon (كلها HasLabel لـ Filament)
├─ Casts/Translations.php      JSON {ar,en} بدون تهريب Unicode (يبقى العربي قابلاً للبحث بـ LIKE)
├─ Models/
│  ├─ Concerns/HasTranslations.php      $model->title = نص اللغة الحالية، $model->translations('title') = المصفوفة
│  ├─ Concerns/InteractsWithImages.php  مقاسات WebP: sm 480 / md 960 / lg 1920
│  ├─ Concerns/FlushesSiteCache.php     أي حفظ/حذف يمسح الكاش
│  └─ Profile (صف واحد) · Category (شجرة) · Work · Skill · Tool · Equipment · Experience · Message · User
├─ Support/
│  ├─ CategoryTree.php         الشجرة في الذاكرة: findByPath, path, lineage, subtreeIds, flatten
│  ├─ SiteCache.php            مفاتيح الكاش الدائم (profile, categories, sitemap) + flush()
│  ├─ Seo.php                  title/description/canonical/hreflang/OG/JSON-LD لكل صفحة
│  ├─ StructuredData.php       عُقد schema.org
│  ├─ VideoEmbed.php           YouTube/Vimeo ← embed/poster/watch URL
│  ├─ WhatsApp.php             رابط wa.me
│  └─ helpers.php              localized_route()
├─ Http/Controllers/           Home, Portfolio (index + show يحلّ المسار), Contact, Sitemap, Robots
├─ View/Components/Picture.php <x-picture> بـ srcset وأبعاد حقيقية
└─ Filament/                   Resources (Works, Categories, Skills, Tools, Equipment, Experiences, Messages),
                               Pages/ManageProfile, Widgets, Support/Translatable (حقلا عربي/إنجليزي)
resources/views/
├─ components/layouts/app.blade.php   <head> كامل (SEO) + header + footer
├─ components/                         picture, work-card, glyph (أيقونات), logo, breadcrumbs, section-heading, page-header
├─ partials/                           header, footer, contact, work-grid, kind-filter, pagination
└─ pages/                              home, portfolio, category, work
lang/{ar,en}/                          site.php (نصوص الواجهة), enums.php, validation.php (ar)
```

## كيف تعمل الأجزاء الأساسية

**اللغات:** كل رابط عام يُسجَّل مرتين في `routes/web.php` باسم `ar.*` (بلا بادئة) و `en.*` (بادئة `en`)، والـ middleware `SetLocale` يضبط اللغة. **استخدم دائماً `localized_route('home')`** لا `route('ar.home')`. الـ slugs مشتركة بين اللغتين، لذلك `Seo` يبني روابط hreflang بتبديل بادئة اسم الـ route فقط.

**الحقول ثنائية اللغة:** أعمدة JSON. القراءة `$work->title` ترجع لغة الصفحة مع رجوع للعربية. الكتابة `['ar' => ..., 'en' => ...]`. في Filament استخدم `Translatable::make('title', 'العنوان', fn ($name) => TextInput::make($name))`.

**مسار الأعمال:** `PortfolioController::show($path)`: إن طابق المسار فئة ← صفحة فئة، وإلا آخر جزء هو slug عمل داخل الفئة الأب. الـ slug للعمل فريد على مستوى الموقع، وللفئة فريد داخل الأب.

**الكاش:** Profile والشجرة والـ sitemap محفوظة للأبد ومُمسوحة عند أي `saved`/`deleted` لنموذج أو Media. لاحظ `config/cache.php → serializable_classes`: أي كلاس جديد يُخزَّن في الكاش يجب إضافته هناك (Laravel 13 يمنع غيرها).

**الصور:** ترفع عبر Filament ← Media Library يولّد WebP فوراً (غير مؤجَّل) ← حدث `MediaHasBeenAddedEvent` يحفظ العرض والارتفاع ← `<x-picture>` يبني `srcset`.

**المسودات:** الأعمال غير المنشورة 404 للزوار، ومرئية للمدير المسجّل مع `noindex` (هذه هي «المعاينة»).

## نموذج البيانات (مختصر)

| الجدول | ملاحظات |
|---|---|
| `profiles` | صف واحد. حقول نصية JSON بلغتين. `career_started_year` يحسب سنوات الخبرة |
| `categories` | `parent_id` ذاتي (حتى 3 مستويات)، `unique(parent_id, slug)`، `restrictOnDelete` |
| `works` | `category_id` (restrict)، `kind` photo/video، `status` draft/published، `published_at`، `media_alt` |
| `skills` · `tools` · `equipment` | `sort` للترتيب بالسحب |
| `experiences` | `ended_on = null` يعني «حالي» |
| `messages` | `read_at`، `work_id` (nullOnDelete)، `locale`، `ip` |
| `media` | Spatie؛ مجموعات: hero, og_image, cover, gallery, logo, image |

## قرارات اتُّخذت (لا تُعِد فتحها دون سبب)

1. **Blade وليس React/SPA**: الصفحات تصل كاملة لـ Google. (طُلب React أولاً، ثم اعتُمد ما في ملف الـ Brief.)
2. **Filament للوحة** بدل بناء لوحة يدوياً: أسرع وأمتن.
3. **Trait ترجمة خاص بدل Spatie Translatable**: Filament يملأ النماذج من `attributesToArray()` فيحصل على المصفوفة كاملة، فتعمل حقول `title.ar` / `title.en` جنباً إلى جنب.
4. **الفيديو خارجي** (YouTube/Vimeo) والمشغّل يُحمَّل بالنقر.
5. **PHP 8.4 مستقل عن XAMPP**: Laravel 13 يحتاج 8.3+، و XAMPP يأتي بـ 8.2. XAMPP يُستخدم لـ MariaDB و phpMyAdmin فقط.
6. **مستخدم قاعدة بيانات خاص** بدل `root`.

## الحالة الحالية

- النسخة الأولى مكتملة وتعمل على MariaDB، و 38 اختباراً ناجحاً.
- التصميم: نسخة «غرفة المونتاج» (Viewfinder + HUD في الـ Hero، شريط تخصصات، أرقام أقسام متسلسلة تلقائياً، الخبرات كخط زمني للمونتاج، معرض Bento).
- المحتوى من السيرة الذاتية مُدخل. الأعمال الحالية **تجريبية** (`DemoContentSeeder`، محلياً فقط).
- **بانتظار العميل:** تواريخ الخبرات الحقيقية (الحالية تقريبية)، موافقة الجهات على أسمائها وشعاراتها، البريد، المعدات وصورها، البرامج، صورة Hero، أعمال حقيقية، النطاق `aymanalferea.com`.
