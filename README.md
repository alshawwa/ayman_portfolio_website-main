# موقع أيمن الفرع · Ayman Al-Ferea Portfolio

موقع Portfolio لمصوّر ومونتير، عربي (`/`) وإنجليزي (`/en`)، مع لوحة تحكم على `/admin`.

**التقنيات:** Laravel 13 · Blade + Tailwind CSS 4 + Alpine.js · Filament 5 (لوحة التحكم) · MySQL · Spatie Media Library (WebP تلقائي) · Spatie Sitemap

## كيف أشغّل المشروع

### التشغيل اليومي (المشروع مثبّت مسبقاً على الجهاز)

1. افتح **XAMPP Control Panel** واضغط **Start** بجانب **MySQL**.
   (Apache غير مطلوب للموقع، شغّله فقط إن أردت فتح phpMyAdmin.)
2. افتح Terminal داخل مجلد المشروع `D:\ayman-portfolio` وشغّل:
   ```bash
   php artisan serve
   ```
3. افتح المتصفح:
   - الموقع بالعربية: http://localhost:8000
   - الموقع بالإنجليزية: http://localhost:8000/en
   - لوحة التحكم: http://localhost:8000/admin

للإيقاف: `Ctrl + C` في الـ Terminal، ثم Stop بجانب MySQL في XAMPP.

### أثناء تعديل التصميم (CSS / JavaScript)

افتح Terminal ثانياً في نفس المجلد واتركه يعمل بجانب `php artisan serve`:

```bash
npm run dev
```

التعديلات تظهر في المتصفح فوراً. عند الانتهاء أوقفه بـ `Ctrl + C` وابنِ النسخة النهائية:

```bash
npm run build
```

### حساب لوحة التحكم

- الإيميل: قيمة `ADMIN_EMAIL` في ملف `.env` (الافتراضي `admin@aymanalferea.com`).
- كلمة السر: قيمة `ADMIN_PASSWORD` في ملف `.env`.
- يمكن تغييرهما بعد الدخول من صفحة الحساب (الدائرة أعلى اللوحة).

### التثبيت لأول مرة (على جهاز جديد)

**المتطلبات:**

| البرنامج | الإصدار | ملاحظة |
|---|---|---|
| PHP | 8.3 أو أحدث | مع الإضافات `gd`, `intl`, `exif`, `pdo_mysql`, `zip`, `fileinfo`. على Windows: `winget install PHP.PHP.8.4` |
| Composer | 2.x | من getcomposer.org |
| Node.js | 20 أو أحدث | من nodejs.org |
| XAMPP | أحدث نسخة | نستخدم منه **MySQL (MariaDB)** و phpMyAdmin فقط. PHP تبع XAMPP (8.2) لا يكفي لـ Laravel 13 |

بعد تثبيت PHP و Composer **أغلق الـ Terminal وافتحه من جديد** حتى يتعرّف على الأوامر.

**1. قاعدة البيانات** — شغّل MySQL من XAMPP، ثم من phpMyAdmin (http://localhost/phpmyadmin → تبويب SQL) نفّذ مرة واحدة:

```sql
CREATE DATABASE ayman_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ayman_portfolio'@'localhost' IDENTIFIED BY 'ضع-كلمة-سر-قوية';
GRANT ALL PRIVILEGES ON ayman_portfolio.* TO 'ayman_portfolio'@'localhost';
```

**2. ملف الإعدادات** — داخل مجلد المشروع:

```bash
copy .env.example .env
```

ثم افتح `.env` واكتب:
- `DB_PASSWORD=` كلمة سر قاعدة البيانات من الخطوة 1.
- `ADMIN_PASSWORD=` كلمة سر لوحة التحكم التي تريدها (إن تُركت فارغة تُولَّد واحدة عشوائية وتُطبع مرة واحدة في الخطوة 4).

**3. تثبيت الحزم وبناء الواجهة:**

```bash
composer install
```

```bash
npm install
```

```bash
npm run build
```

**4. تجهيز التطبيق والبيانات:**

```bash
php artisan key:generate
```

```bash
php artisan storage:link
```

```bash
php artisan migrate --seed
```

`--seed` يُنشئ حساب المدير ومحتوى السيرة الذاتية (المهارات، الفئات، الخبرات)، ومحلياً فقط: أعمال ومعدات وأدوات تجريبية لمعاينة التصميم.

**5. التشغيل:** `php artisan serve` ثم افتح http://localhost:8000

### إعادة البيانات للبداية

يحذف **كل** البيانات ويعيد إنشاءها من الصفر (لا تستخدمه بعد إدخال محتوى حقيقي):

```bash
php artisan migrate:fresh --seed
```

### مشاكل شائعة

| المشكلة | السبب والحل |
|---|---|
| الموقع يعطي خطأ 500 أو `Connection refused` | MySQL متوقف: Start بجانب MySQL في XAMPP |
| `php` أو `composer` غير معروف | أغلق الـ Terminal وافتحه من جديد بعد التثبيت |
| `Unable to locate file in Vite manifest` | شغّل `npm run build` |
| الصور المرفوعة لا تظهر | شغّل `php artisan storage:link` |
| MySQL لا يبدأ في XAMPP | المنفذ 3306 مستخدم من برنامج آخر: أوقفه أو غيّر المنفذ من Config → my.ini ثم عدّل `DB_PORT` في `.env` |
| `Port 8000 is in use` | شغّل على منفذ آخر: `php artisan serve --port=8001` |
| التعديلات لا تظهر | `php artisan optimize:clear` ثم حدّث الصفحة |

## الاختبارات

```bash
php artisan test
```

تعمل افتراضياً على SQLite في الذاكرة (لا تلمس بياناتك). لتشغيلها على MySQL: أنشئ قاعدة `ayman_portfolio_test` بنفس طريقة الخطوة 1 وامنح المستخدم صلاحياتها، ثم مرّر `DB_CONNECTION=mariadb DB_DATABASE=ayman_portfolio_test` للأمر `vendor/bin/phpunit`.

## البنية

| المسار | الدور |
|---|---|
| `routes/web.php` | كل رابط عام يُسجَّل مرة لكل لغة (`ar.home` على `/`، `en.home` على `/en`) |
| `app/Http/Controllers/PortfolioController.php` | يحلّ `/portfolio/{path}` إلى فئة أو عمل داخل فئته |
| `app/Support/CategoryTree.php` | شجرة الفئات في الذاكرة (مسارات، أبناء، أسلاف) بلا استعلامات إضافية |
| `app/Support/Seo.php` · `StructuredData.php` | العنوان، الوصف، canonical، hreflang، Open Graph، JSON-LD |
| `app/Support/SiteCache.php` | كاش دائم يُمسح تلقائياً عند أي تعديل في المحتوى أو الصور |
| `app/Models/Concerns/HasTranslations.php` | الحقول ثنائية اللغة (JSON) مع رجوع للعربية |
| `app/Models/Concerns/InteractsWithImages.php` | مقاسات WebP (480/960/1920) لكل صورة مرفوعة |
| `app/Filament/` | لوحة التحكم |
| `resources/views/` | الواجهة (Blade) |
| `tests/Feature/` | اختبارات الصفحات العامة، نموذج التواصل، واللوحة |

ملفات العمل مع الـ AI: `app_prompt.md` · `context.md` · `agent_rules.md` · `plan.md` · `new_feature.md`.

## النشر (Production)

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
php artisan filament:optimize
```

في `.env` على الخادم: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://aymanalferea.com`، وإعدادات البريد (`MAIL_*`) لتصل إشعارات الرسائل. فعّل OPcache في PHP.
`robots.txt` يمنع الفهرسة في غير بيئة الإنتاج تلقائياً.

## محتوى ينتظر العميل

- تواريخ الخبرات (حالياً تقريبية في `database/seeders/ContentSeeder.php`) وموافقة الجهات على ظهور أسمائها وشعاراتها.
- البريد الإلكتروني، قائمة المعدات وصورها، البرامج المستخدمة.
- صورة الـ Hero، وأعمال حقيقية (الأعمال الحالية تجريبية وتُنشأ محلياً فقط).
