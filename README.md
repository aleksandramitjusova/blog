# Blog

Laravel blog with posts, images, tags, comments, authentication and post management.

## Local setup

Install PHP and Composer, plus Bun or Node.js/npm. Enable the required PHP extensions, including PDO SQLite.

```sh
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
php artisan storage:link
bun install
bun run build
php artisan serve
```

Open http://localhost:8000. For frontend development run `bun run dev` in a separate terminal. Run `php artisan test` to execute tests.

## Updating an existing installation

Back up the database, then run `php artisan migrate`. This adds categories, follows, likes and user slugs without resetting existing records. Optionally run `php artisan db:seed --class=CategorySeeder` to populate example categories. The public JSON endpoint is `GET /api/posts`.
