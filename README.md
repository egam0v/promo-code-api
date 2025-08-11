# Promo-kod va chegirmalar boshqaruv tizimi (Laravel API)

## 📝 Loyihaning maqsadi

Laravel 10+ yordamida promo-kodlar, chegirmalar va kampaniyalarni boshqarish uchun REST API yaratish.  
Xaridorlarga chegirma berish, promo-kodlarni aktivlashtirish va validatsiya qilish imkoniyatlari taqdim etiladi.

---

## ⚙️ Asosiy funksiyalar

- Promo-kodlar va aksiyalarni CRUD bilan boshqarish  
- Promo-kodlarni CSV fayldan import qilish  
- Promo-kodlarning validatsiyasi: amal qilish muddati, usage limit, minimal buyurtma summasi, faollik  
- Har bir promo-kod mijoz tomonidan bir martadan ko‘p ishlatilmasligi  
- Usage limitga yetganda avtomatik deaktivatsiya  
- API uchun token asosidagi autentifikatsiya (Laravel Sanctum)  
- Transactionlar yordamida ma’lumotlarning yaxlitligi  
- Custom validation rules  
- Swagger hujjatlar (L5-Swagger)  
- Docker yordamida loyiha konteynerlarda ishga tushiriladi  
- Minimal Blade frontend: promo-kodni tekshirish va CSV import uchun web forma  

---

## 🧰 Texnologiyalar

- PHP 8.2+  
- Laravel 10+  
- MySQL 8+  
- Docker & Docker Compose  
- Laravel Sanctum (API auth)  
- League CSV (CSV import)  
- L5-Swagger (API hujjatlar)  
- Bootstrap 5 (frontend styling)  

---

## 🚀 Loyihani ishga tushirish

1. Loyihani klonlash:

```bash
git clone https://github.com/yourusername/promo-code-api.git
cd promo-code-api
```

2. .env faylini sozlash (.env.example dan nusxa oling):

3. Docker konteynerlarni ishga tushirish:

``` bash
docker-compose up -d --build
```

4. Kontayner ichiga kirib migratsiyalarni bajarish:

```bash
docker exec -it promo-api-app bash
php artisan migrate --seed
```