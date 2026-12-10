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

<img width="1364" height="728" alt="image" src="https://github.com/user-attachments/assets/06c91427-3814-4444-8c7d-d1ecaf108e29" />

<img width="1366" height="690" alt="image" src="https://github.com/user-attachments/assets/c4965048-f693-4d03-8d55-6ab73b85dad4" />

<img width="1366" height="690" alt="image" src="https://github.com/user-attachments/assets/ad7e8d46-43a8-4f88-8a2c-7683def95536" />

<img width="1358" height="687" alt="image" src="https://github.com/user-attachments/assets/8f62ace1-fb94-41a9-9a0c-9fb9148779f2" />

![Uploading image.png…]()
