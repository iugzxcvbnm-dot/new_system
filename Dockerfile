# استخدام صورة PHP الرسمية مع سيرفر Apache
FROM php:8.0-apache

# تحديد المجلد الرئيسي للعمل داخل الحاوية
WORKDIR /var/www/html

# تثبيت إضافة mysqli لتمكين الاتصال بقاعدة البيانات (مهم لمشروعك)
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# نسخ محتويات مجلد src فقط إلى الحاوية
COPY src/ .

# فتح المنفذ 80 للمتصفح
EXPOSE 80