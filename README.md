# Smart Library

نظام استعارة كتب: API لتطبيق الموبايل ولوحة إدارة ويب (عربي وإنكليزي). مبني على Laravel 11.

## التشغيل

المطلوب: PHP 8.2 أو أحدث، و Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
# إذا ملف database/database.sqlite مو موجود، أنشئه فارغاً
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

- لوحة الإدارة: http://127.0.0.1:8000/admin
- بيانات البداية وحساب المدير: شوف `database/seeders`.
- لرفع أغلفة حتى 5MB ارفع `upload_max_filesize` و `post_max_size` بملف `php.ini`.

## الإعدادات (`.env`)

| المتغير | الاستخدام |
|---|---|
| `OTP_DRIVER` | طريقة إرسال رمز التحقق: `log` (بملف `storage/logs`) أو `telegram` أو `textbee` |
| `TELEGRAM_BOT_TOKEN`, `TELEGRAM_BOT_URL` | بوت تليجرام |
| `TEXTBEE_API_KEY` | إرسال SMS |
| `MAIL_*` | إرسال رمز التحقق على الإيميل (`MAIL_MAILER=smtp`) |

## الإيميل والتقييم

- `register/send-code` بيقبل `email` اختياري، وإذا انبعت بيوصل الرمز عليه.
- `password/send-code` بيقبل `channel=email` ليوصل الرمز على الإيميل المحفوظ.
- `POST /api/books/{book}/rating` مع `stars` من 1 لـ 5، للكتب المستلمة فقط.

لا ترفع ملف `.env` على Git.

## أوامر إضافية

- تذكيرات الإرجاع: `php artisan schedule:work`
- بوت تليجرام: `php artisan telegram:listen`
- الاختبارات: `php artisan test`

## الـ API

- المسارات بملف `routes/api.php`، وكلها تحت `/api`.
- أرسل `Accept: application/json`، وللمسارات المحمية `Authorization: Bearer <token>`.
- رسائل الأخطاء بالعربي افتراضياً، وبالإنكليزي مع `Accept-Language: en`.
