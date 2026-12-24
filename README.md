# CourseHub

دليل دورات باستخدام Laravel 13 وBootstrap 5 RTL. بيانات الدورات داخل CourseController ولا يحتاج المشروع إلى قاعدة بيانات.

## التشغيل

استخدم PHP 8.3 أو 8.4 وComposer من داخل مجلد المشروع.

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan serve
```

افتح http://127.0.0.1:8000. بعد الإعداد الأول يكفي تشغيل السيرفر.

## اختبار المشروع

- افتح /courses للدورات الست، ثم /courses/category/web لدورتي الويب.
- افتح تفاصيل Laravel وتأكد أن الرابط /courses/4 حتى بعد الفلترة.
- جرّب /courses/999 و /unknown للتأكد من صفحة الخطأ.
- لعرض المسارات نفّذ `php artisan route:list --except-vendor`.
