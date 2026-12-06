# نظام إدارة معدات المختبر

Laboratory equipment lending system built with Laravel 12 and MySQL.

## المميزات
- تسجيل دخول المسؤول
- إحصائيات المعدات وقائمة الإعارات المتأخرة
- إضافة المعدات وتعديلها وحذفها
- إعارة وإرجاع الأجهزة مع التحقق من الكمية المتاحة
- البحث باسم الجهاز أو تاريخ الإرجاع

## المتطلبات
PHP 8.2 أو أحدث، Composer، MySQL

## التشغيل
1. `composer install`
2. انسخ `.env.example` إلى `.env`
3. `php artisan key:generate`
4. أنشئ قاعدة بيانات باسم `lab_equipment`
5. عدّل في `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lab_equipment
DB_USERNAME=root
DB_PASSWORD=

ADMIN_EMAIL=admin@lab.com
ADMIN_PASSWORD=
```

اكتب كلمة مرور خاصة بك في `ADMIN_PASSWORD`.

6. `php artisan migrate --seed`
7. `php artisan serve` ثم افتح http://127.0.0.1:8000
