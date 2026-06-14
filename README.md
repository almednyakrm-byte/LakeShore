# LakeShore

## نظرة عامة
تم إنشاء هذا المشروع تلقائياً باستخدام وكيل الذكاء الاصطناعي المتقدم.

## نوع المشروع
dashboard

## الوحدات الرئيسية
properties, rentals, bookings, users, reports

## الجداول في قاعدة البيانات
property, rental, booking, user, report, page, permission, page_permission, user_permission

## كيفية التشغيل
1. تأكد من تثبيت Docker و Docker Compose.
2. انتقل إلى مجلد المشروع:
   ```bash
   cd "LakeShore"
   ```
3. شغل الحاويات:
   ```bash
   docker-compose up -d
   ```
4. افتح المتصفح على: [http://localhost](http://localhost)

## هيكل المشروع
- `database/schema.sql` – مخطط قاعدة البيانات
- `backend/` – واجهة برمجة التطبيقات (PHP)
- `frontend/` – الواجهة الأمامية (PHP + HTML + JS)
- `docker-compose.yml` – تشغيل المشروع بضغطة واحدة

## الصلاحيات المبدئية
- الضيف: ['home', 'properties_list', 'property_details']...
- المستخدم: ['home', 'properties_list', 'property_details']...
- المدير: ['admin_dashboard', 'properties_manage', 'rentals_manage']...

## ملاحظات
تم إنشاء هذا المشروع بواسطة وكيل master_agent. يمكنك تعديله يدوياً حسب الحاجة.


## 📧 للتواصل
almednyakrm@gmail.com
