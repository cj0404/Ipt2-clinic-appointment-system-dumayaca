# Clinic Appointment System

A full-stack clinic appointment management platform built with Laravel 12, Laravel Breeze, Vue 3, Inertia, Tailwind CSS, MySQL, queued jobs, PDF export, and QR code support.

## Features

- Role-based access for `admin`, `doctor`, and `patient`
- Separate dashboards per role
- CRUD management for doctors, patients, and appointments
- Patient self-service appointment booking
- Doctor appointment status updates
- Profile image uploads using Laravel storage
- Mailtrap-ready appointment emails using Laravel Mailables
- Queued background jobs for appointment notifications and report generation
- Appointment observer dispatching jobs on create and update
- Browser reporting with filtered analytics
- PDF export using `barryvdh/laravel-dompdf`
- QR code generation for appointment detail access

## Tech Stack

- Backend: Laravel 12
- Auth/UI: Laravel Breeze + Vue 3 + Inertia
- Frontend styling: Tailwind CSS
- Database: MySQL
- Queue: database driver
- Email: Mailtrap SMTP

## Default Seed Accounts

Run the seeder to create these accounts:

- Admin: `admin@clinic.test` / `password`
- Doctor: `doctor@clinic.test` / `password`
- Patient: `patient@clinic.test` / `password`

## Setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Prepare the environment:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure MySQL and Mailtrap in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_appointment
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS=no-reply@clinic.test
MAIL_FROM_NAME="Clinic Appointment System"

QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
```

4. Run migrations, seeders, and storage link:

```bash
php artisan migrate --seed
php artisan storage:link
```

5. Start the app:

```bash
composer run dev
```

This starts:

- Laravel server
- queue listener
- log watcher
- Vite dev server

For production-like queue processing, run:

```bash
php artisan queue:work
```

## Reporting

- Admin users can view appointment analytics at `admin/reports`
- PDF export downloads a formatted report immediately
- Queue PDF triggers background report generation and stores the file in `storage/app/public/reports`

## Notes

- The project expects a running MySQL server for normal usage.
- Tests run against the test environment and passed in this workspace.
- If you want Redis instead of database queues, update `QUEUE_CONNECTION` and Redis settings in `.env`.
