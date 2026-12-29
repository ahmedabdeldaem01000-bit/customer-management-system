# راوي — نظام إدارة محتوى (CMS) لمجلة إلكترونية

نسخة جاهزة للتشغيل: فيها كل المكتبات (`vendor`) وملفات الواجهة المبنية (`public/build`)،
فمش محتاج Node ولا Composer على السيرفر. تحتاج بس PHP + MySQL.

الصفحات: الموقع (الرئيسية، الأرشيف، صفحة المقال، التصنيفات، التواصل، المفضلة)،
لوحة تحكم للأدمن والمدير، ولوحة للكاتب (كتابة المقالات، المسودات، التعليقات، الإحصائيات).

---

## 1) المتطلبات

| الحاجة | الإصدار |
|---|---|
| PHP | 8.1 أو أحدث (اتجرب على 8.2) |
| MySQL / MariaDB | MySQL 5.7+ أو MariaDB 10.3+ |
| Apache أو Nginx | مع إمكانية توجيه الطلبات لـ `public/` |

إضافات PHP المطلوبة:

```
bcmath, ctype, curl, dom, fileinfo, json, mbstring, openssl, pcre,
pdo, pdo_mysql, tokenizer, xml, gd, zip
```

`pdo_mysql` أهمهم: من غيره الصفحة هتطلع خطأ 500.

---

## 2) خطوات التركيب

### أ) رفع الملفات
1. فك ضغط ملف الـ zip.
2. ارفع محتويات المجلد **داخل** مجلد الموقع على السيرفر.
3. **مهم:** الدومين لازم يشاور على مجلد `public` نفسه، مش على جذر المشروع.
   - لو الاستضافة بتخليك تختار (مثل cPanel → Document Root) اختار `public`.
   - لو مش ممكن، ارفع محتويات `public` في الجذر وعدّل مسار `vendor` و `bootstrap`
     في `index.php` (أو ارفع المشروع كله فوق الـ `public_html`).
   - على Nginx:
     ```nginx
     root /var/www/rawi/public;
     index index.php;
     location / { try_files $uri $uri/ /index.php?$query_string; }
     ```

### ب) عمل قاعدة البيانات واستيراد المحتوى
1. من cPanel أو phpMyAdmin اعمل قاعدة بيانات جديدة، مثلًا `rawi`،
   بترميز `utf8mb4_unicode_ci`.
2. اعمل مستخدم للقاعدة واعطه صلاحيات كاملة عليها.
3. استورد ملف **`database/rawi-demo.sql`**:
   - **phpMyAdmin:** اختار القاعدة → تبويب Import → اختار الملف → Go.
   - **أو من السطر (SSH):**
     ```bash
     mysql -u USERNAME -p NAMA_DB < database/rawi-demo.sql
     ```
   الملف فيه الجداول + بيانات ديمو كاملة (10 مقالات، 9 تصنيفات، 40 مستخدم،
   تعليقات وتقييمات ومشاهدات)، وجدول `migrations` كذلك، فمش محتاج تشغّل أي migrations.

### ج) ملف الإعدادات `.env`
1. انسخ `.env.example` باسم `.env`:
   ```bash
   cp .env.example .env
   ```
2. عدّل فيه:
   ```env
   APP_URL=https://your-domain.com
   DB_DATABASE=rawi
   DB_USERNAME=اسم_المستخدم
   DB_PASSWORD=كلمة_السر
   ```
   (لو قاعدة البيانات على سيرفر تاني، غيّر `DB_HOST` كمان.)

3. **مفتاح التشفير `APP_KEY`** — لازم يتولد مرة واحدة:
   ```bash
   php artisan key:generate
   ```
   لو مفيش SSH/طرفية: حط في `.env` أي قيمة عشوائية 32 بايت بترميز base64، مثلًا:
   ```env
   APP_KEY=base64:8fJ2kQ1pXz7wR4tY6uV0bN3mC5sA9dF2gH4jK6lP8qE=
   ```
   (استخدم قيمة مختلفة عن اللي هنا. القيمة دي بتُستخدم لتشفير الكوكيز والجلسات،
   لو غيّرتها بعد التشغيل هيخرج كل المستخدمين من الجلسة، وده كل حاجة.)

### د) صلاحيات المجلدات
المجلدات دي لازم تكون قابلة للكتابة من السيرفر (755 أو 775):

```
storage/
storage/app
storage/framework
storage/framework/cache
storage/framework/sessions
storage/framework/views
storage/logs
bootstrap/cache
```

على Linux:
```bash
chmod -R 775 storage bootstrap/cache
```

### هـ) ربط مجلد الصور المرفوعة
الصور اللي بترفع من اللوحة بتتخزن في `storage/app/public` وبتظهر من `public/storage`:

```bash
php artisan storage:link
```

لو مفيش SSH: اعمل symlink يدوي من مدير الملفات في cPanel:
`public/storage` → يشاور على `storage/app/public`
(أو ارفع صورك مباشرة في `public/storage` بعد ما تعمل المجلد).

### و) خطوات أخيرة (لو عندك SSH)
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## 3) الدخول للوحة التحكم

- لوحة الأدمن: `https://your-domain.com/admin`
- لوحة الكاتب: `https://your-domain.com/Author/dashboard`

بيانات الديمو (غيّرها فورًا بعد التركيب):

| الدور | الإيميل | كلمة السر |
|---|---|---|
| مدير (كل الصلاحيات) | `hhazm6745@gmail.com` | `Hazem@2005` |
| كاتب | `Auhtor@email.com` | `Aa@11111` |

**تغيير كلمة السر:** من داخل اللوحة → الملف الشخصي (Profile).
أو من الداتابيز مباشرة: عمود `password` في جدول `users` مخزّن بـ bcrypt،
فلو هتحط قيمة يدوي، ولّدها بـ:
```bash
php artisan tinker --execute="echo bcrypt('كلمة_السر_الجديدة');"
```

**إضافة مستخدمين:** من اللوحة → المستخدمين / الأدمن / الكتّاب.
الصلاحيات بتتحدد بجدول `rules`: 1 = مستخدم عادي، 2 = كاتب، 3 = مدير، 4 = أدمن.

---

## 4) تغيير اسم الموقع

الاسم بيتقرأ من متغيّر واحد في `.env`:

```env
APP_NAME=Rawi
```

بعد التغيير:
```bash
php artisan config:clear
```

وبيتغير تلقائيًا في: عنوان الصفحة (title)، اسم الموقع في الهيدر، سايدبار اللوحة،
وشاشة الدخول. مش محتاج تعدّل أي كود.

---

## 5) تغيير اللوجو

اللوجو حاليًا **رسمة SVG** (حرف "ر" + نقطة) في مربع برتقالي، عشان يطلع بنفس الشكل
على أي جهاز وأي خط. موجود في 4 ملفات:

```
resources/views/site/layout/header.blade.php        ← هيدر الموقع
resources/views/Admin/layout/sidebar.blade.php      ← سايدبار الأدمن
resources/views/site/author/layout/sidebar.blade.php ← سايدبار الكاتب
resources/views/layouts/guest.blade.php             ← شاشة الدخول/التسجيل
```

كل واحد فيهم فيه بلوك زي ده:

```blade
<span class="site-brand__mark" aria-hidden="true"><svg viewBox="0 0 24 24" ...>
    <path d="M8 7c0 5.2 2.4 7.6 8.5 7.6"/>
</svg></span>{{ config('app.name') }}
```

عشان تحط لوجو صورة بدل الرسمة، استبدل `<svg>...</svg>` بـ:

```blade
<img src="{{ asset('site/images/logo.png') }}" alt="" style="height:28px">
```

وحط الصورة في `public/site/images/logo.png`. اللون البرتقالي بتاع المربع في
`public/site/Style/css/responsive.css` (كلاس `.site-brand__mark`)، ولون الأدمن في
`public/Admin/css/custom.css`.

---

## 6) حاجات مهمة تعرفها

- **مش محتاج Node ولا Composer.** `vendor/` و`public/build` موجودين جاهزين.
  لو غيّرت ملفات الـ CSS/JS في `resources/` بعدين، ساعتها تحتاج `npm run build`.
- **نموذج التواصل** بيحفظ الرسائل في الداتابيز (مش بيبعت إيميل)، وبتشوفها من
  اللوحة → الرسائل. إعدادات `MAIL_*` موجودة لو حبيت تضيف إرسال لاحقًا.
- **الإشعارات الفورية (Pusher)** اختيارية. من غير مفاتيح، التنبيهات بتتسجل في اللوج
  والموقع شغال عادي.
- **النسخ الاحتياطي:** اكفل نسخة من الداتابيز + مجلد `storage/app/public` (فيه صور
  الكتّاب والمستخدمين المرفوعة).
- **الوضع:** `APP_DEBUG=false` في `.env`. لو ظهر خطأ 500 مؤقتًا وقت التركيب،
  خليه `true` مؤقتًا عشان تشوف السبب، وارجّعه `false` بعد ما تخلص.

## 7) حل المشاكل الشائعة

| المشكلة | السبب والحل |
|---|---|
| صفحة بيضا أو خطأ 500 | `APP_KEY` فاضي، أو `pdo_mysql` مش متسطّب، أو صلاحيات `storage` |
| الصفحة تفتح من غير تنسيق (CSS ناقص) | `public/build` مش مرفوع، أو الدومين مش على `public` |
| الصور المرفوعة مش ظاهرة | `php artisan storage:link` ما اتعملش |
| خطأ 419 عند تسجيل الدخول | صلاحيات `storage/framework/sessions` |
| العربية طالعة رموز `????` | الداتابيز مش `utf8mb4` — اعمل القاعدة من جديد بـ `utf8mb4_unicode_ci` واستورد الـ SQL تاني |

## 8) بنية المشروع باختصار

```
app/            الكود (Controllers / Models / Requests)
database/       الـ migrations + ملف الديمو rawi-demo.sql
public/         نقطة الدخول + الأصول المبنية (build) + صور الموقع
resources/      القوالب (Blade) + CSS/JS المصدر
routes/         كل الراوتس في routes/web.php و routes/auth.php
storage/        اللوجز + الملفات المرفوعة + الكاش
vendor/         مكتبات PHP (جاهزة، مش محتاجة composer)
```
