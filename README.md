# 🚀 Laravel Deployment Guide

## **1. Persiapan Server**
Pastikan server memiliki software berikut:
- PHP >= 8.1
- SQlite
- Composer
- Node.js & NPM
- Web server (Apache/Nginx)
- Supervisor (untuk queue management)

---

## **2. Clone Repository & Checkout Branch Clean Code**
Login ke server dan clone repository:
```sh
cd /var/www/
git clone https://github.com/username/project.git project
cd project
git checkout clean-code
```

Jika sudah ada, update kode terbaru:
```sh
git pull origin clean-code
```

---

## **3. Konfigurasi Environment**
Buat file `.env` berdasarkan `.env.example`:
```sh
cp .env.example .env
```
Sesuaikan database, email, dan konfigurasi lainnya:
```sh
nano .env
```
Pastikan **mode production** sudah diaktifkan:
```
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error
```
Simpan (`CTRL + X`, lalu `Y` untuk save).

---

## **4. Install Dependencies**
```sh
composer install --no-dev --optimize-autoloader
npm install && npm run build
```

---

## **5. Konfigurasi Storage & Permission**
```sh
php artisan storage:link
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## **6. Setup Database**
```sh
php artisan migrate --force
php artisan db:seed --force  # Jika ada seeder
```

---

## **7. Cache Optimization**
```sh
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## **8. Restart Web Server**
```sh
sudo systemctl restart nginx  # Jika pakai Nginx
sudo systemctl restart apache2  # Jika pakai Apache
```

---

## **9. Tes Aplikasi**
Buka browser dan cek aplikasi:
```
http://yourdomain.com
```
Pastikan semua fitur berjalan dengan baik.

---

## 🎯 **Selesai!**
Laravel berhasil di-deploy ke production dengan clean code! 🚀
