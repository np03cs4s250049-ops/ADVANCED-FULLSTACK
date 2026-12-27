# Advanced Fullstack — Training Institute Management System

Laravel 12 training institute app with separate coursework branches. The **main** branch contains the current responsive application and Workshop 8 design sources.

## Quick start on your laptop (macOS/Linux or Git Bash)

Open a terminal, then run these commands one at a time:

```bash
git clone https://github.com/np03cs4s250049-ops/ADVANCED-FULLSTACK.git
cd ADVANCED-FULLSTACK
php -v
composer --version
node -v
npm -v
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan db:seed --class=DemoDataSeeder
npm install
npm run build
php artisan serve
```

Open http://127.0.0.1:8000 in your web browser. Login:
- Email: `admin@example.com`
- Password: `Admin@123` (local demo only)

The optional fictional demo records make it easy to see search and three pages of students right away. New users can also register normally. The admin sees all courses, but users see only courses they personally create. Students are shared.

On **Windows PowerShell**, replace the two file commands with:
```powershell
Copy-Item .env.example .env
New-Item database/database.sqlite -ItemType File
```
Use PHP 8.2+, Composer, Git, Node.js 20.19+ or 22.12+ and the PDO SQLite or PDO MySQL PHP extension. DBeaver is a database client, not a MySQL server. SQLite works without installing/running MySQL.

## If your lecturer requires MySQL with DBeaver

1. Start your local MySQL server (XAMPP, MySQL Community Server, or equivalent).
2. Connect to it in DBeaver using the appropriate username and password.
3. Open a SQL Editor and run `CREATE DATABASE training_institute CHARACTER SET utf8mb4;`.
4. Open the project's `.env` in your text editor and configure the existing DB lines as follows:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=training_institute
DB_USERNAME=root
DB_PASSWORD=
```
Use your actual database credentials (not necessarily root/blank). Save the file; then run:
```bash
php artisan config:clear
php artisan migrate --seed
php artisan db:seed --class=DemoDataSeeder
php artisan serve
```
Refresh DBeaver's schema to see users, courses, and students. Do not commit .env or database passwords.

## Workshop branches

| Branch | Deliverable |
| --- | --- |
| Workshop2 | MVC/DRY: student/course MVC and reusable Blade views |
| Workshop3 | REST API, Form Requests, JSON Resources; branches from Workshop2 |
| Workshop4 | Auth, role, ownership, Laravel Gates; branches from Workshop2 as requested |
| Workshop5 | Debounced Fetch search and student pagination |
| Workshop6 | Tailwind v4 styling and responsive layout |
| Workshop8 | Mobile design source, interactive prototype and editable Figma generator |
| main | Latest application plus design and submission guide |

To run an earlier workshop independently, clone that branch into its own folder. This avoids mixing database migrations and dependencies.
```bash
git clone --branch Workshop3 https://github.com/np03cs4s250049-ops/ADVANCED-FULLSTACK.git workshop3
cd workshop3
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```
For Workshop2 and Workshop3 use the public web routes (no login). For Workshop4 and Workshop5 use `php artisan migrate --seed` for the admin. Workshop6 requires `npm install` and `npm run build`. Use a separate SQLite file or a separate MySQL database for each branch. Do not run `migrate:fresh` on a database containing records you need.

## Workshop 3 API testing
Start Workshop3 and test both `/api/students` and `/api/courses`. Use Postman or curl; send `Accept: application/json` with requests and `Content-Type: application/json` with JSON bodies.
- GET list / single record: 200
- POST create: 201
- PUT or PATCH update: 200
- DELETE: 204
- Invalid data: 422; missing record: 404

## Tests
```bash
php artisan test
```
Automated tests use a separate in-memory SQLite database. Main includes the Workshop4/5 tests; the Workshop2/3 branches contain their dedicated tests.

## Workshop 8
Open `workshop8/prototype.html` directly in a browser. See `workshop8/README.md` for the two workflows and instructions for generating actual editable Figma screens from the included development plugin source. The final editable Figma design and tested prototype are available [here](https://www.figma.com/design/WuRu0spIrNW3No8Gsc6Qoc/Workshop-8-%E2%80%94-Training-Institute-Mobile-UI?node-id=0-1&p=f&t=I3flziYlB4XxYXyA-0). Anyone with the link can view.

## Troubleshooting
- `vendor/autoload.php not found`: run `composer install`.
- `No application encryption key`: run `php artisan key:generate`.
- Database file missing: create `database/database.sqlite` and migrate.
- `Vite manifest not found`: run `npm install`, then `npm run build`.
- Port already used: run `php artisan serve --port=8001` and open the printed URL.
- For local development styling updates, start `npm run dev` in another terminal.

## Submission files
Open the [submission-reports](submission-reports/) folder for Word reports for each workshop, including genuine browser screenshots and API verification. Original screenshots and automated test logs are in [evidence](submission-reports/evidence/). Workshop 8 includes the final Figma design and verified click-through workflows.
