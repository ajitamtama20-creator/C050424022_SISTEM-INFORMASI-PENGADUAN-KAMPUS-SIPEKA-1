SIPEKA - Sistem Informasi Pengaduan Kampus (Laravel stubs)

Overview
- This folder contains controller, model, migration and Blade view stubs for the SIPEKA application (Sistem Informasi Pengaduan Kampus). Drop these files into a fresh Laravel project and follow the setup steps below.

Quick setup
1. Create a new Laravel project (on your machine):

```bash
composer create-project laravel/laravel sipeka
cd sipeka
```

2. Copy the files from this `sipeka-laravel-stubs` folder into your Laravel project, keeping the same paths under `app/`, `database/migrations/`, `resources/views/`, and `routes/`.

3. Install frontend auth scaffolding (Bootstrap + auth UI):

```bash
composer require laravel/ui --dev
php artisan ui bootstrap --auth
npm install && npm run dev
```

Alternatively you can use Breeze or Jetstream.

4. Update `.env` with your database settings, then run:

```bash
php artisan migrate
php artisan storage:link
```

5. Seed admin user (create manually or via tinker):

```bash
php artisan tinker
\App\Models\User::create(['name'=>'Admin','email'=>'admin@example.com','password'=>bcrypt('password'),'is_admin'=>1]);
```

6. Start dev server:

```bash
php artisan serve
```

Notes
- The stubs assume you have a `users` table (default Laravel). We use a simple `is_admin` boolean on `users` to gate the admin dashboard.
- Customize categories, styling and roles per your needs. The admin dashboard Blade mimics the screenshot layout using Bootstrap cards and a table.

Additional notes for a complete, tidy install
- Register middleware: copy `app/Http/Middleware/IsAdmin.php` into your Laravel project and register it in `app/Http/Kernel.php` under `$routeMiddleware`:

```php
'is_admin' => \App\Http\Middleware\IsAdmin::class,
```

- Run the seeder to create initial admin user:

```bash
php artisan db:seed --class=\Database\Seeders\AdminUserSeeder
```

- Use the provided Form Requests (`StoreReportRequest`, `RespondRequest`) by replacing validation in controllers. Files are in `app/Http/Requests/`.

- Place `public/css/sipeka.css` into your project's `public/css/` and include it in `resources/views/layouts/app.blade.php` with `<link href="/css/sipeka.css" rel="stylesheet">`.

- After copying files, run `php artisan migrate` then `php artisan db:seed --class=Database\\Seeders\\AdminUserSeeder`.

Folder mapping (what to copy where)
- `app/*` -> `app/`
- `database/migrations/*` -> `database/migrations/`
- `database/seeders/*` -> `database/seeders/`
- `resources/views/*` -> `resources/views/`
- `routes/web.php` -> `routes/web.php` (merge with existing routes carefully)
- `public/css/sipeka.css` -> `public/css/sipeka.css`

If you want, I can now:
- Create a zip of all stub files ready for download.
- Further polish the admin UI (icons, responsive tweaks) to match the screenshot exactly.

