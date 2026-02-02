# 📚 Technical Documentation - Perpus Digital

## 1. Project Overview
**Perpus Digital** is a lightweight Library Management System developed to demonstrate CRUD (Create, Read, Update, Delete) operations using Laravel. The project features a modern, responsive UI built with Tailwind CSS and includes specific configurations for Shared Hosting deployment (InfinityFree).

## 2. Technology Stack
- **Backend Framework**: Laravel 8.x
- **Language**: PHP 7.4 - 8.1
- **Frontend**: Tailwind CSS v3.1
- **Build Tool**: Vite (Custom integration for Laravel 8)
- **Database**: MySQL
- **Development Environment**: Laragon (Windows)

## 3. Key Features
- **Book Management**: Full CRUD capability (Add, Edit, Delete, View List).
- **Responsive UI**: Modern interface with Indigo color scheme, Card layouts, and mobile-friendly Navbar.
- **Dynamic Navigation**: Navbar active states based on current route (`routeIs` logic).
- **Interactive Home**: Hero section and clickable feature cards.
- **Validation**: Server-side validation for data integrity.

## 4. Special Configurations

### A. Vite Support for Laravel 8
Since Laravel 8 does not natively support the `@vite` Blade directive, a custom polyfill was implemented in `resources/views/layouts/app.blade.php` to handle asset loading:
- **Dev Mode**: Checks for the existence of `public/hot` file to serve assets from the local Vite server (`http://localhost:5173`).
- **Production Mode**: Reads `public/build/manifest.json` to serve compiled hashed assets.

### B. Shared Hosting Deployment Structure (InfinityFree)
To adhere to security best practices on shared hosting where root access is limited:
1.  **Public Folder**: Contents of `public/` are placed in the hosting root (`htdocs/`).
2.  **Core Application**: The Laravel core (`app`, `vendor`, `.env`, etc.) is placed in a subfolder named `perpus-core/` inside `htdocs/`.
3.  **Path Adjustment**: The `index.php` file is modified to point to `perpus-core`:
    ```php
    require __DIR__.'/perpus-core/vendor/autoload.php';
    $app = require_once __DIR__.'/perpus-core/bootstrap/app.php';
    ```
4.  **Security**: Access to `perpus-core` is blocked via `.htaccess` (`Deny from all`).

## 5. Local Installation Guide

### Prerequisites
- PHP >= 7.3
- Composer
- Node.js & NPM
- MySQL

### Steps
1.  **Clone/Download Project**
2.  **Install Dependencies**:
    ```bash
    composer install
    npm install
    ```
3.  **Environment Setup**:
    - Copy `.env.example` to `.env`.
    - Set database credentials (`DB_DATABASE`, `DB_USERNAME`, etc.).
    - Generate Key: `php artisan key:generate`.
4.  **Database Migration**:
    ```bash
    php artisan migrate
    ```
5.  **Frontend Build**:
    - For Development (Hot Reload): `npm run dev`
    - For Production (Build): `npm run build`
6.  **Storage Link**:
    ```bash
    php artisan storage:link
    ```
7.  **Run Server**:
    - Via Artisan: `php artisan serve`
    - Via Laragon: Access `http://perpus-digital.test` (Ensure directory junction is set if project is outside `www`).

## 6. Directory Structure (Deployment View)

```text
htdocs/
├── build/                  # Compiled Assets
├── index.php               # Entry Point (Modified)
├── .htaccess               # URL Rewrite Rules
├── perpus-core/            # Protected Application Core
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── .env                # Production Config (Debug=False)
│   ├── .htaccess           # Security (Deny from all)
│   └── ...
```

---
*Documented on: February 2, 2026*
