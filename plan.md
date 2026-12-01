# plan.md — خطة التنفيذ

> الخطة مقسّمة لمراحل صغيرة، كل مرحلة تنتهي بشيء يعمل ويُختبر ويُعمل له commit.
> الـ AI ينفّذ **مرحلة واحدة في كل مرة** ثم يتوقف للمراجعة.
> الرموز: ✅ منجز · 🔄 جارٍ · ⏳ بانتظار العميل · ⬜ لم يبدأ

---

## المرحلة 0 — البيئة والأساس ✅

- ✅ تثبيت PHP 8.4 و Composer (XAMPP يأتي بـ PHP 8.2 وهو لا يكفي لـ Laravel 13)
- ✅ إنشاء مشروع Laravel 13 على `D:\ayman-portfolio` و git
- ✅ تثبيت Filament 5، Spatie Media Library، Spatie Sitemap
- ✅ Tailwind 4 + Alpine.js + الخطوط محلياً عبر Fontsource
- ✅ `config/site.php` (اللغات، مقاسات الصور، عدد العناصر في الصفحة)

**التحقق:** `php artisan serve` يعمل، `npm run build` ينجح.

## المرحلة 1 — نموذج البيانات ✅

- ✅ Migration واحد لجداول المحتوى (profiles, skills, tools, equipment, experiences, categories, works, messages)
- ✅ Enums: WorkKind, WorkStatus, EquipmentKind, RequestType, SkillIcon
- ✅ `HasTranslations` + Cast `Translations` (JSON بلا تهريب Unicode)
- ✅ `InteractsWithImages` (WebP 480/960/1920) و `FlushesSiteCache`
- ✅ النماذج والعلاقات والـ Scopes (`published`, `showcase`)
- ✅ Seeders: المدير، محتوى السيرة الذاتية، أعمال تجريبية (محلياً فقط)

**التحقق:** `migrate:fresh --seed` ينجح والبيانات صحيحة.

## المرحلة 2 — الروابط واللغات ✅

- ✅ تسجيل الروابط مرة لكل لغة (`ar.*` على `/`، `en.*` على `/en`) + `SetLocale`
- ✅ `localized_route()` و `CategoryTree` (حل المسارات المتداخلة بلا استعلامات)
- ✅ `PortfolioController::show` يحل `{path}` إلى فئة أو عمل
- ✅ ملفات اللغة `lang/{ar,en}/site.php` و `enums.php` و `validation.php`

**التحقق:** كل رابط في هيكل الـ Brief يرجع 200، والمسار الخاطئ 404.

## المرحلة 3 — الواجهة العامة ✅

- ✅ Layout: `<head>` و header (قائمة جوال + مبدّل لغة لنفس الصفحة) و footer
- ✅ مكونات: `<x-picture>`, `<x-work-card>`, `<x-glyph>`, `<x-logo>`, `<x-breadcrumbs>`
- ✅ الرئيسية: Hero، المهارات، المعدات، الخبرات، المعرض، التواصل
- ✅ صفحات: كل الأعمال، الفئة، العمل (Lightbox + فيديو بالنقر)، 404
- ✅ الهوية: الألوان، أقواس الإطار، Playhead مع التمرير، دخول الأقسام كـ«قطع» (CSS فقط)

**التحقق:** RTL و LTR صحيحان، عرض الجوال سليم، CSS ≈ 8KB و JS ≈ 19KB بعد الضغط.

## المرحلة 4 — SEO ✅

- ✅ `Seo`: title, description, canonical, hreflang + x-default, OG, robots
- ✅ `StructuredData`: Person, ProfessionalService, BreadcrumbList, CollectionPage, VideoObject, ImageGallery
- ✅ `sitemap.xml` بالنسختين و hreflang، مخزّن ويُمسح عند النشر
- ✅ `robots.txt` ديناميكي (يمنع الفهرسة خارج الإنتاج)

**التحقق:** JSON-LD موجود في كل صفحة، والـ sitemap يتحدّث فور نشر عمل (اختبار).

## المرحلة 5 — نموذج التواصل ✅

- ✅ `ContactRequest`: الهاتف أو البريد إلزامي، Honeypot، Rate limit 3/دقيقة
- ✅ الحفظ أولاً ثم إشعار بريد (فشل البريد لا يضيع الرسالة)
- ✅ «اطلب عملاً مشابهاً» يملأ النموذج باسم العمل

## المرحلة 6 — لوحة التحكم (Filament) ✅

- ✅ الأعمال: نموذج بلغتين، صور بالسحب أو رابط فيديو، alt إلزامي، SEO تلقائي، معاينة، نشر جماعي
- ✅ الفئات: شجرة مجمّعة حسب الأب، ترتيب بالسحب، منع حذف فئة غير فارغة
- ✅ المهارات، الأدوات، المعدات، الخبرات (ManageRecords)
- ✅ الرسائل: عدّاد، تعليم مقروء عند الفتح، رد بواتساب/بريد
- ✅ صفحة الملف الشخصي و SEO، ولوحة معلومات بالإحصائيات وآخر الرسائل

## المرحلة 7 — الاختبارات والجودة ✅

- ✅ 38 اختبار Feature: الصفحات، المسارات، المسودات، الفيديو، الصور، sitemap، التواصل، اللوحة، ترقيم الأقسام
- ✅ Pint
- ✅ README

## المرحلة 8 — MySQL على XAMPP ✅

- ✅ قاعدة `ayman_portfolio` بـ utf8mb4 ومستخدم خاص
- ✅ `migrate --seed` على MariaDB 10.4
- ✅ الاختبارات كاملة على قاعدة `ayman_portfolio_test`: 37/37
- ✅ التحقق من حفظ العربي والبحث فيه واستعلامات JSON

---

## المرحلة 9 — المحتوى الحقيقي ⏳

- ⏳ صورة Hero (4:5، بالكاميرا واللابتوب، إضاءة جانبية)
- ⏳ البريد الإلكتروني للتواصل
- ⏳ تواريخ الخبرات الحقيقية + موافقة الجهات على الأسماء والشعارات
- ⏳ قائمة المعدات بصورها، والبرامج المستخدمة بشعاراتها
- ⏳ 5–10 أعمال من كل نوع + روابط الفيديوهات
- ⏳ نبذة بالإنجليزية (أو نكتبها ويراجعها)
- ⬜ حذف الأعمال التجريبية قبل الإطلاق

## المرحلة 10 — الهوية النهائية ⬜

- ⬜ ملف SVG نهائي للشعار بمسافات وأوزان مضبوطة (يستبدل `components/logo.blade.php` و `public/favicon.svg`)
- ⬜ مراجعة التصميم على الجوال مع العميل وتعديلات Hi-fi

## المرحلة 11 — الإطلاق ⬜

- ⬜ تسجيل النطاق `aymanalferea.com` (البدائل: `.net` أو `ayman-alferea.com`)
- ⬜ استضافة PHP 8.4 + MySQL، و HTTPS
- ⬜ `.env` الإنتاج: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, إعدادات `MAIL_*`
- ⬜ `php artisan optimize` و `filament:optimize` و OPcache
- ⬜ قياس Lighthouse على الجوال (هدف: LCP < 2.5s، CLS < 0.1)
- ⬜ Google Search Console + إرسال sitemap
- ⬜ نسخ احتياطي دوري لقاعدة البيانات ومجلد `storage/app/public`

## أفكار لاحقة (خارج النطاق الحالي)

- آراء الجهات (Testimonials) — مثال مكتوب في `new_feature.md`
- مدونة
- إحصائيات زيارات بسيطة في اللوحة

## سجل التحديثات

- **2026-10-12 — تصميم أقوى:** Hero بعدسة كاميرا و HUD (REC، Timecode حي، ISO/f/shutter، نقطة تركيز) وإضاءة Teal/Orange · شريط تخصصات متحرك · أرقام أقسام كبيرة متسلسلة تلقائياً (إصلاح غياب القسم 02 عند فراغ المعدات) · الخبرات كخط زمني للمونتاج يُظهر التعاونات المتداخلة · معرض Bento بعمل مميز كبير · بطاقة واتساب بارزة ونموذج بأزرار نوع الطلب · Footer بالشعار · ترويسة مضيئة للصفحات الداخلية · Grain سينمائي. معدات وأدوات تجريبية محلياً في `DemoContentSeeder`.
