# 🚀 Project Management System

A simple Project Management System built with Laravel 12 and Filament 4.  
This application supports project management, ticket tracking, Kanban board, timeline view, epics, comments, role-based access control, and email notifications.

---

## 📦 Requirements

- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

---

# ⚡ Installation Guide

Follow all steps below to ensure the application runs properly.

---

## 1️⃣ Clone Repository

```bash
git clone https://github.com/your-username/your-repository.git
cd your-repository
```

---

## 2️⃣ Install Dependencies

```bash
composer install
npm install
```

---

## 3️⃣ Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_management
DB_USERNAME=root
DB_PASSWORD=
```

---

## 4️⃣ Run Database Migration

```bash
php artisan migrate
php artisan storage:link
```

---

## 5️⃣ Create Admin User

```bash
php artisan make:filament-user
```

---

## 6️⃣ Activate Role & Permission

Required to enable role-based access control.

```bash
php artisan shield:setup
php artisan shield:install
php artisan shield:super-admin
php artisan shield:generate --all --option=policies
```

---

## 7️⃣ Compile Frontend Assets

```bash
npm run dev
```

If this step is skipped, UI components may not work properly.

---

## 8️⃣ Configure Queue (For Email Notifications)

Add in `.env`:

```env
QUEUE_CONNECTION=database
```

Run:

```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```

Without running `queue:work`, email notifications will not be sent.

---

## 9️⃣ Run Application

```bash
php artisan serve
```

Access the admin panel at:

```
http://localhost:8000/admin
```

---

# ✅ Common Issues

| Problem | Solution |
|----------|----------|
| 403 Forbidden | Run `php artisan shield:super-admin` |
| Buttons not clickable | Run `npm run dev` |
| Email not sent | Run `php artisan queue:work` |
| Permission not working | Run `php artisan shield:generate --all --option=policies` |

---

# 📌 Features

- Project management
- Ticket management with status tracking
- Kanban board view
- Timeline view
- Epic management
- Comment system
- Multi-user ticket assignment
- Role-based access control
- Email notifications via queue
- Google OAuth login support (optional)

---
