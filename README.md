# 🚀 Project Management System
---

# 📦 Spesifikasi Sistem

- PHP 8.2+
- Laravel 12
- Composer
- Node.js & NPM
- MySQL
- Docker

---

## 1️⃣ Clone Repository

```bash
git clone https://github.com/username/nama-repository.git
cd nama-repository
```

---

## 2️⃣ Install Dependency

```bash
composer install
npm install
```

Penjelasan:
- `composer install` → menginstall semua dependency PHP
- `npm install` → menginstall dependency frontend (Vite, Tailwind, dll)

---

## 3️⃣ Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_management
DB_USERNAME=root
DB_PASSWORD=
```

---

## 4️⃣ Migrasi Database

```bash
php artisan migrate
```

Perintah ini membuat semua tabel yang dibutuhkan aplikasi.

---

## 5️⃣ Storage Link

```bash
php artisan storage:link
```

Digunakan agar file upload bisa diakses melalui browser.

---

## 6️⃣ Buat User Admin (WAJIB)

```bash
php artisan make:filament-user
```

User ini digunakan untuk login ke panel admin.

---

## 7️⃣ Aktifkan Role & Permission (WAJIB AGAR TOMBOL AKTIF)

Aplikasi menggunakan Filament Shield untuk Role Based Access Control.

Jalankan:

```bash
php artisan shield:setup
php artisan shield:install
php artisan shield:super-admin
php artisan shield:generate --all --option=policies
```

Jika langkah ini dilewati:
- Tombol bisa tidak muncul
- Menu tidak terlihat
- Bisa muncul error 403 Forbidden

---

## 8️⃣ Compile Frontend (WAJIB AGAR UI NORMAL)

```bash
npm run dev
```

Jika tidak dijalankan:
- Tampilan bisa rusak
- Komponen tidak responsif
- Tombol tidak berfungsi normal

---

## 9️⃣ Konfigurasi Queue (WAJIB UNTUK EMAIL NOTIFIKASI)

Tambahkan di `.env`:

```env
QUEUE_CONNECTION=database
```

Lalu jalankan:

```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```

Jika `queue:work` tidak dijalankan:
- Email notifikasi tidak akan terkirim

---

## 🔟 Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di:

```
http://localhost:8000/admin
```

---

# 🐳 Jika Menggunakan Docker

Untuk menjalankan container:

```bash
docker compose up -d
```

Untuk menghentikan:

```bash
docker compose down
```

---

# 🔐 Login Google (Opsional)

Tambahkan di `.env`:

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
```

Redirect URI yang digunakan:

```
http://localhost:8000/auth/google/callback
```

---

# 📬 Konfigurasi Email

Untuk development:

```env
MAIL_MAILER=log
```

Untuk production (SMTP):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email@gmail.com
MAIL_PASSWORD=app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=email@gmail.com
MAIL_FROM_NAME="Project Management System"
```

---

# ⚠️ Masalah Umum & Solusi

| Masalah | Solusi |
|----------|---------|
| 403 Forbidden | Jalankan `php artisan shield:super-admin` |
| Tombol tidak muncul | Jalankan `php artisan shield:generate --all --option=policies` |
| Tampilan rusak | Jalankan `npm run dev` |
| Email tidak terkirim | Jalankan `php artisan queue:work` |
| Error database | Pastikan `.env` sudah benar dan jalankan `php artisan migrate` |

---

# 📌 Catatan Penting

- Tidak menggunakan `pip` karena ini bukan project Python.
- Semua perintah utama menggunakan `composer`, `npm`, dan `php artisan`.
- Pastikan `.env` tidak diupload ke GitHub.

---

# ✅ Checklist Instalasi

- [ ] composer install
- [ ] npm install
- [ ] cp .env.example .env
- [ ] php artisan key:generate
- [ ] php artisan migrate
- [ ] php artisan make:filament-user
- [ ] php artisan shield:generate --all --option=policies
- [ ] npm run dev
- [ ] php artisan queue:work
- [ ] php artisan serve

---
