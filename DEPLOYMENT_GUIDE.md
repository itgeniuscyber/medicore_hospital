# Hospital Management System - Deployment Guide

This guide contains the crucial steps and environment settings needed to switch between your **Local Machine (XAMPP)** and a **Production Environment (Laravel Cloud / Forge / VPS)**. 

Keep this file safe!

---

## 1. Environment Settings (`.env` file)

When deploying to Laravel Cloud or any production server, you must update the following variables in your `.env` file via their dashboard.

### 🔴 Production Settings (Laravel Cloud)
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-custom-domain.com

# Database (Laravel Cloud usually handles this automatically)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_management
DB_USERNAME=your_production_user
DB_PASSWORD=your_secure_password

# Email Verification & Notifications (Real SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org  # Or SendGrid, Resend, etc.
MAIL_PORT=587
MAIL_USERNAME=your_smtp_user
MAIL_PASSWORD=your_smtp_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="no-reply@your-domain.com"
MAIL_FROM_NAME="MediCore Hospital"

# SSL Peer Verification (MUST BE TRUE IN PRODUCTION)
MAIL_VERIFY_PEER=true
MAIL_VERIFY_PEER_NAME=true
```

### 🟢 Local Settings (Your XAMPP Machine)
If you ever pull the code back down to your laptop to work on it, your `.env` should look like this:
```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Local Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_management
DB_USERNAME=root
DB_PASSWORD=

# Local Email (Simulated - writes to storage/logs/laravel.log)
MAIL_MAILER=log
MAIL_FROM_ADDRESS="test@localhost"

# Local SSL Bypass (Fixes the STARTTLS error in XAMPP)
MAIL_VERIFY_PEER=false
MAIL_VERIFY_PEER_NAME=false
```

---

## 2. Compiling Frontend Assets (Tailwind & Alpine)

Laravel Cloud generally runs the build process for you. However, if it doesn't, your styles (the Teal theme and Dark Mode) won't show up. 

If the site looks "broken" or unstyled in production, ensure the deployment script runs:
```bash
npm install
npm run build
```

---

## 3. Database Migrations & Initial Setup

When you deploy for the very first time, the database will be completely empty. You must run the migrations to create the tables. In Laravel Cloud, you can usually trigger this via the UI, or by adding it to the deployment script:
```bash
php artisan migrate --force
```

*(Note: Because your database is empty, you will need to register the very first user via the web interface, and then manually change their `role` to `admin` in the production database using a tool like TablePlus or phpMyAdmin so you can access the "System Users" panel).*

---

## 4. Caching for Performance

In production, you want the app to be blazing fast. Ensure these commands are run during deployment:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**If you ever edit your `.env` file in production**, you must clear the cache or the changes won't take effect!
```bash
php artisan config:clear
```