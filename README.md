# Training Institute Management System — Workshop 6
Laravel 12 MVC and DRY refactor: resource routes, reusable Blade components, shared forms, student/course CRUD.

## Local setup
Requires PHP 8.2+ (with PDO, SQLite or MySQL extension), Composer and Git.
```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
php artisan serve
```
Open http://127.0.0.1:8000. SQLite is the default; for MySQL create an empty database in DBeaver and set DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env. For Windows PowerShell use Copy-Item .env.example .env and New-Item database/database.sqlite -ItemType File.
Run `php artisan test` for automated checks.

## Authentication
Run `php artisan db:seed` after migration. Local demonstration admin: admin@example.com / Admin@123. Do not deploy demo credentials. Regular users register themselves and may manage only their own courses; students are shared.
If upgrading from Workshop 2, use a fresh database or back up and remove existing unowned courses as required by the brief.

## Search and pagination
Course search is owner-scoped and uses debounced Fetch. Student records load dynamically, ten per page. Previous/Next and no-results states are provided.

## Responsive design
Tailwind CSS v4 is compiled by Vite. Use `npm run dev` in a separate terminal for hot reload, or `npm run build` to compile static assets.
