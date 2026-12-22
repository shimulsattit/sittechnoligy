# SIT Institute Website — Laravel + Vue 3

A fast, fully dynamic institute website. Built first for **Sumaya Institute of
Technology (SIT), Katakhali, Rajshahi**, but designed to be rebranded for any
other institute client from the admin panel — no code changes needed.

**Stack:** Laravel 13 (PHP 8.3) API backend + Vue 3 SPA frontend (Vite),
Laravel Sanctum admin login, SQLite locally / MySQL in production.

## Features

**Public website**
- Home (hero, popular courses, facilities, director's message, latest notices, admission CTA)
- About, Courses list + course details
- **Student Result** — search by registration number or roll number,
  marksheet-style result card with print / save-as-PDF
- Online Admission application form
- Notices list + details, Contact page with map

**Admin panel** (`/admin/login`)
- Dashboard with counts and recent applications
- **Site Settings** — institute name, tagline, logo upload, phone, email,
  address, Facebook link, brand color, hero/about/director text
- Courses CRUD (with image upload)
- Notices CRUD
- Student Results CRUD + **CSV import** with downloadable sample template
- Admission applications list (approve / reject / delete)
- Change admin password

## Admin login (seeded)

| Email | Password |
|---|---|
| `admin@sittechnology.org` | *(seeded default — see DatabaseSeeder; change immediately after first login)* |

> ⚠️ **Change this password immediately after first login**
> (Admin → Site Settings → Change Admin Password).

## Run locally

Requirements: PHP 8.3+, Composer, Node 20+ (only for frontend changes).

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed   # SQLite, no DB setup needed
npm install
npm run build                      # production frontend build
php artisan serve                  # http://127.0.0.1:8000
```

For frontend development with hot reload, run `npm run dev` in a second
terminal instead of `npm run build`.

Seeded sample data: 7 sample courses (fees/durations are placeholders —
edit in admin), 3 sample notices, and 3 sample student results
(`SIT-2026-0001`, `SIT-2026-0002`, `SIT-2025-0107`) so result search can be
tested immediately. Delete the sample results after importing real data.

## Rebrand for another client

1. Deploy a fresh copy (steps below) and run `php artisan migrate --seed`.
2. Login to `/admin/login`.
3. **Site Settings:** change institute name, tagline, logo, phone, email,
   address, Facebook link, brand color, hero/about/director text.
4. **Courses / Notices:** delete the samples, add the client's real ones.
5. **Student Results:** import the client's results via CSV (below).
6. Change the admin password.

That's it — the whole site (header, footer, homepage, result marksheet,
browser title) follows the settings.

## Student result CSV import

Admin → Student Results → **Download Sample CSV**, fill it in Excel, upload.

Header row must use these column names:

```
registration_number, roll_no, student_name, father_name, mother_name,
cgpa, subject, course_duration, passing_year, date_of_birth, address
```

- `registration_number` and `student_name` are required; the rest optional.
- `subject` = course name. `date_of_birth` format: `YYYY-MM-DD`.
- Importing a row whose `registration_number` already exists **updates**
  that student; new registration numbers are inserted. Safe to re-import.
- The importer reports how many rows were added/updated and lists bad lines.

## Deploy on aaPanel VPS (MySQL, no Node on server)

The frontend is **pre-built** in `public/build/` — the VPS does not need Node.
Upload the project including `public/build/` and `vendor/` (or run
`composer install --no-dev` on the server).

1. In aaPanel, create the website and a MySQL database + user.
2. Set the site's **document root to the project's `public/` folder**
   (same as the other Laravel sites).
3. Upload/extract the project files into the site folder.
4. Create `.env` from `.env.example` and set:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_db_name
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password
   ```
5. Run in the aaPanel terminal (PHP 8.3/8.4):
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan config:cache
   php artisan route:cache
   ```
6. Make sure `storage/`, `bootstrap/cache/` and `public/uploads/` are
   writable by the web server user (`www`):
   ```bash
   chown -R www:www storage bootstrap/cache public/uploads
   chmod -R 775 storage bootstrap/cache public/uploads
   ```
7. Enable SSL (Let's Encrypt) in aaPanel, then login at
   `https://your-domain.com/admin/login` and **change the admin password**.

Notes:
- Uploaded logos/course images are stored in `public/uploads/` (no storage
  symlink needed).
- If you change frontend code later, run `npm run build` locally and upload
  the new `public/build/` folder.
- After changing `.env`, re-run `php artisan config:cache`.

## Project structure

```
app/Http/Controllers/Api/          Public API (settings, courses, notices,
                                   result search, admission)
app/Http/Controllers/Api/Admin/    Admin API (auth, settings, CRUD, CSV import)
app/Models/                        Setting, Course, Notice, StudentResult,
                                   AdmissionApplication
database/seeders/DatabaseSeeder.php  Admin user + SIT seed data
resources/js/views/                Public Vue pages
resources/js/views/admin/          Admin panel pages
resources/css/app.css              Design system (brand color = --primary)
routes/api.php                     All API routes
routes/web.php                     SPA catch-all route
public/build/                      Pre-built frontend (upload as-is)
public/uploads/                    Admin-uploaded logo/course images
```
