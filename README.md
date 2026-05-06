# ExamTrack Reports

ExamTrack Reports is a Laravel application for viewing imported exam performance data. It provides an exam-wise report dashboard, student attempt list, leaderboard, and detailed question-level result view.

## Features

- Exam-wise performance dashboard
- Student attempt table with score, correct, wrong, and skipped counts
- Top 10 leaderboard for each exam
- Detailed student result page with selected and correct answers
- AJAX exam filter without full page reload
- Laravel pagination for large student lists
- SQL dump import command for large MySQL/MariaDB dumps
- Lookup sync for imported `users` and `exams`
- Report data formatted through Laravel resources
- Model accessors for display fields like student name and exam title

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL or MariaDB

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=exam_track_db
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

## Import Exam Data

Use the custom importer to create/import the database, run migrations, and sync placeholder lookup rows:

```bash
php artisan db:import-sql /home/user/Downloads/test.sql --database=exam_track_db --migrate --sync-lookups
```

If you need to recreate the database before import:

```bash
php artisan db:import-sql /home/user/Downloads/test.sql --database=exam_track_db --fresh --migrate --sync-lookups
```

You can also sync lookups manually:

```bash
php artisan reports:sync-lookups
```

## Run The Project

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000/reports
```

## Main Routes

- `/reports` - Exam report dashboard
- `/reports/attempts/{attempt}` - Student attempt result details

## Testing And Formatting

```bash
php artisan test
./vendor/bin/pint
```

## Notes

- Imported report tables use integer IDs, so the local `users` and `exams` lookup tables are aligned with the imported exam data.
- The report page still works with normal GET requests if JavaScript or AJAX is unavailable.
- Do not commit `.env`, database dumps, `vendor`, or `node_modules`.
