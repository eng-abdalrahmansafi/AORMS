# Airport Operational Resource Management System (AORMS)

نظام إدارة الموارد والعمليات التشغيلية للمطار، مبني باستخدام **Laravel 12** و **Layered Architecture** مع قاعدة بيانات **PostgreSQL**.

## 📌 مميزات النظام ومعماريته
- **معمارية متعددة الطبقات (Layered Architecture):** فصل الـ Controllers عن منطق العمل (Service Layers) لضمان نظافة الكود وسهولة الصيانة.
- **مصفوفة الصلاحيات الشاملة (Role Access Matrix):** دعم 5 أدوار تشغيلية (`Admin`, `Coordinator`, `Check-in`, `Gate`, `HR`).
- **نظام التدقيق الأمني (Audit Logging):** تسجيل كافة العمليات الحساسة وتتبع عنوان IP للمستخدم مع حماية كلمات المرور.
- **جودة البرمجيات (100% Passed Tests):** اجتياز 91 اختباراً برمجياً (Unit & Feature Tests) بنجاح تام.

## 📄 تقرير التخرج
يمكنك الاطلاع على التقرير البرمجي والهندسي الكامل للمشروع من خلال الرابط:
- [تحميل تقرير التخرج (PDF)](./docs/AORMS_Final_Report.pdf)
-## 🚀 تشغيل المشروع محلياً

```bash
# 1. استنساخ المستودع
git clone [https://github.com/eng-abdalrahmansafi/AORMS.git](https://github.com/eng-abdalrahmansafi/AORMS.git)
cd aorms

# 2. تثبيت الحزم البرمجية
composer install
npm install && npm run build

# 3. إعداد البيئة وقاعدة البيانات
cp .env.example .env
php artisan key:generate

# 4. تشغيل المايجريشن والبيانات التجريبية
php artisan migrate:fresh --seed

# 5. تشغيل الاختبارات والخادم المحلي
php artisan test
php artisan serve
