# Training Institute Management System — Workshop 2
Laravel 12 MVC and DRY refactor: resource routes, reusable Blade components, shared forms, student/course CRUD.

## Local setup
Requires PHP 8.2+ (with PDO, SQLite or MySQL extension), Composer and Git.
```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```
Open http://127.0.0.1:8000. SQLite is the default; for MySQL create an empty database in DBeaver and set DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env. For Windows PowerShell use Copy-Item .env.example .env and New-Item database/database.sqlite -ItemType File.
Run `php artisan test` for automated checks.
