# Manajemen Alumni

A comprehensive web-based alumni management system for schools. Provides self-service portals for alumni and administrative dashboards for staff to manage alumni data, career services, achievements, document legalization, tracer studies, and more.

## Features

- **Alumni Profile** – Self-service profile editing, photo & document upload
- **Master Data** – Departments, graduation years, school classes
- **Career Portal** – Job listings with publish/close/reopen workflow
- **Achievements** – Alumni submit achievements; admin review & publish
- **News** – News articles with publish/unpublish/archive
- **Legalization** – Online document legalization requests with full pipeline (verify → process → ready → complete) + QR verification
- **Tracer Study** – Graduate follow-up surveys with admin statistics
- **Reports & Statistics** – Role-based analytics dashboards (Admin, Operator, Principal)
- **Audit Log** – Full activity trail for admin oversight
- **Notifications** – In-app notification center
- **Role-Based Access** – Administrator, Operator, Kepala Sekolah, and Alumni roles
- **Export** – CSV & PDF data export

## Tech Stack

| Layer          | Technology                                             |
| -------------- | ------------------------------------------------------ |
| Framework      | [Laravel 12](https://laravel.com)                      |
| Frontend       | [Bootstrap 5](https://getbootstrap.com) (no Tailwind)  |
| Icons          | [Bootstrap Icons](https://icons.getbootstrap.com)      |
| Charts         | [Chart.js](https://www.chartjs.org) via CDN            |
| Rich Text      | [Quill](https://quilljs.com) v2 (free, no API key)     |
| Database       | MySQL (configurable, SQLite supported)                 |
| Auth           | Laravel Breeze (Blade)                                 |
| RBAC           | [spatie/laravel-permission](https://spatie.be/docs/laravel-permission) |
| PDF            | [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) |
| Build Tool     | [Vite](https://vitejs.dev)                             |

## Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL (or SQLite for local development)

## Setup

```bash
# 1. Clone & enter the project
cd manajemen-alumni

# 2. Install PHP dependencies
composer install

# 3. Copy & configure environment
copy .env.example .env
# Edit .env: set DB_DATABASE, DB_USERNAME, DB_PASSWORD for MySQL
# or leave SQLite as-is for quick local setup

# 4. Generate app key
php artisan key:generate

# 5. Run database migrations & seeders
php artisan migrate --seed

# 6. Install & build frontend assets
npm install
npm run build

# 7. Start the dev server (or use Laravel Herd/Valet)
php artisan serve
```

Visit `http://localhost:8000` and log in with a seeded admin account.

## Dev Server (with queue & logs)

```bash
composer run dev
```

This starts the PHP server, queue listener, log tailer, and Vite dev server concurrently.

## Testing

```bash
composer run test
```
