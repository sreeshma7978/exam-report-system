# SQL Import Fix

Your system does not have the `mysql` terminal client installed, so this project includes a Laravel importer that uses PHP PDO instead.

## Import Into `exam_track_db`

Run this from the project root:

```bash
php artisan db:import-sql /home/user/Downloads/test.sql --database=exam_track_db --migrate --sync-lookups
```

That command will:

1. Create `exam_track_db` if it does not exist.
2. Stream-import `/home/user/Downloads/test.sql`.
3. Run Laravel migrations for the new project tables.
4. Create placeholder `users` and `exams` rows for IDs found in `exam_attempt`.

## If The Database Is Half Imported

If you already tried importing and the database is in a broken/partial state, rerun with `--fresh`:

```bash
php artisan db:import-sql /home/user/Downloads/test.sql --database=exam_track_db --fresh --migrate --sync-lookups
```

`--fresh` drops and recreates `exam_track_db`, so use it only when you are okay clearing that local database.

## Alternative: Install MySQL Client

If you want the normal terminal import command, install a client first:

```bash
sudo apt install mysql-client-core-8.0
```

Then import:

```bash
mysql -u root -p --max_allowed_packet=512M --default-character-set=utf8mb4 exam_track_db < /home/user/Downloads/test.sql
php artisan migrate
php artisan reports:sync-lookups
```
