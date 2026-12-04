# Santi Yuwa Club (SYC) — PHP + Neon PostgreSQL

A responsive football-club website and admin dashboard built with plain PHP 8.1+, PDO PostgreSQL, HTML/CSS and vanilla JavaScript. It is not WordPress.

## Included
- Public home, about, teams/squad, fixtures & results, news, gallery, sponsors, contact
- Admin login and dashboard
- Manage players, fixtures/results, news, gallery, sponsors and club settings
- Contact form submissions stored in Neon
- CSRF protection, password hashing, prepared SQL statements and session login
- Responsive mobile-first layout

## Deploy
1. Create a Neon project and copy its connection details.
2. In Neon SQL Editor, run `database/schema.sql`.
3. Upload this folder to a PHP 8.1+ host with `pdo_pgsql` enabled.
4. Copy `.env.example` to `.env` and fill in the Neon connection values.
5. Visit `/install.php` once to create the first admin account. Delete `install.php` after setup.
6. Visit `/admin/login.php`.

For Neon, use the pooled connection string if your host has connection limits. Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, and `DB_PORT=5432`; enable SSL with `DB_SSLMODE=require`.

## Local run
```bash
php -S localhost:8000
```
Then open `http://localhost:8000`.

## Default content
The club name and location are set to **Santi Yuwa Club (SYC), Urlabari-9, Morang, Nepal**. Player names, match details, sponsors, phone, email and social links are sample/empty content and should be replaced with verified club information in the admin panel.
