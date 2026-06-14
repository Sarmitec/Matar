# مكتبة مطر - متجرإلكتروني

متجر إلكتروني متكامل متخصص لمكتبة مبني باستخدام PHP و MySQL.

## الميزات

- **واجهة أمامية:** تصفح المنتجات، بحث وتصفية، سلة مشتريات متطورة (تحديث فوري للكمية بدون إعادة تحميل)، إتمام شراء
- **لوحة تحكم المسؤول:** إدارة المنتجات (إضافة / تعديل / حذف)، إجمالي المنتجات والتصنيفات
- **إدارة الطلبات:** متابعة طلبات الزبائن من لوحة التحكم
- **نظام مستخدمين:** تسجيل، دخول، ملف شخصي
- **واجهة عربية:** تصميم كامل من اليمين لليسار (RTL) مع خط Tajawal

## تقنيات

- PHP (MVC بسيط)
- MySQL
- HTML5 / CSS3 / JavaScript (AJAX)
- Font Awesome 6

## التثبيت

1. انقل الملفات إلى مجلد `htdocs` في XAMPP
2. استورد ملف `database/matar.sql` عبر phpMyAdmin
3. تأكد من تشغيل Apache و MySQL
4. افتح `http://localhost/Matar/home.php`

## هيكل المشروع

```
Matar/
├── admin/
│   ├── dashboard.php      # لوحة التحكم
│   ├── products.php       # إدارة المنتجات
│   ├── add-product.php    # إضافة منتج
│   ├── edit-product.php   # تعديل منتج
│   ├── orders.php         # إدارة الطلبات
│   └── admin-auth.php     # صلاحيات المسؤول
├── core/
│   ├── classes/
│   │   ├── Database.php   # الاتصال بقاعدة البيانات
│   │   ├── Product.php    # منطق المنتجات
│   │   ├── Cart.php       # منطق السلة
│   │   ├── Order.php      # منطق الطلبات
│   │   └── User.php       # منطق المستخدمين
│   └── includes/
│       ├── header.php     # رأس الصفحة
│       └── footer.php     # تذييل الصفحة
├── assets/
│   ├── css/
│   └── js/
├── database/
│   └── matar.sql          # هيكل قاعدة البيانات
├── cart.php
├── checkout.php
├── login.php
├── register.php
└── home.php
```

## الترخيص

مشروع تعليمي.
