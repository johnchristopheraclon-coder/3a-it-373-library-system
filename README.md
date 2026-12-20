# Library Management System

A web-based library system built with **Laravel 13** for IT 373.

## Features

- **Roles**: Admin, Staff and Student, each with their own dashboard
- **Books**: catalog with covers, ISBN, description and search
- **Categories**: managed by admins
- **Borrowing**: students request books, admin/staff approve them with a **7-day loan period**
- **Returns**: students or staff mark books as returned; overdue loans are tracked
- **Users**: admins manage accounts and roles
- **Export**: download the book list as CSV

## Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Set your database in `.env` (MySQL or SQLite) before running `migrate`.

## Test accounts

| Role    | Email               | Password |
|---------|---------------------|----------|
| Admin   | admin@example.com   | password |
| Staff   | staff@example.com   | password |
| Student | student@example.com | password |

## Built with

Laravel 13 · PHP 8.4 · MySQL · Pico CSS