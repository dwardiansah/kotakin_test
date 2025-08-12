# Technical Test

Dokumentasi ini menjelaskan informasi dasar mengenai aplikasi, mulai dari username-password default, versi teknologi yang digunakan, serta panduan singkat penggunaannya.

![Landing Page](docs/landing-page.png)
![Dashboard](docs/dashboard.png)

## Daftar Username & Password Default

| Role        | Username (Email)     | Password     |
|-------------|----------------------|--------------|
| Admin       | admin@test.com       | password     |


## Versi Teknologi

| Komponen         | Versi           |
|------------------|-----------------|
| PHP              | 8.2.x           |
| Laravel Framework| 12.x            |
| MySQL            | 8.x             |
| Node.js          | 18.x            |
| Composer         | 2.x             |


## Panduan Penggunaan Aplikasi

### Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/dwardiansah/kotakin_test
   cd kotakin_test

2. Install dependency:

   ```bash
   composer install
   npm install && npm run dev

3. Buat file .env:

   ```bash
   cp .env.example .env

4. Atur konfigurasi database di .env:

   ```bash
   DB_DATABASE=kotakin_test
   DB_USERNAME=root
   DB_PASSWORD=

5. Key Generate dan Migrate Database:

   ```bash
   php artisan key:generate
   php artisan migrate --seed


## Developer
- Nama: Dwi Wardiansah
- Email: dwi.wardiansah@gmail.com
- GitHub: https://github.com/dwardiansah