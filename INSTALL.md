# Qnect – Installation (cPanel / PHP 8+ / MySQL)

## 1. Upload files

Upload the entire project to your hosting (e.g. `public_html` or a subdomain folder). Ensure `index.php` and `.htaccess` are in the document root. Keep `uploads/` and `uploads/confessions/` writable by the web server.

## 2. Create database (cPanel)

- MySQL Databases → Create database and user; assign user to database with ALL PRIVILEGES.
- Note: database name, username, password.

## 3. Import schema and seed

In phpMyAdmin (or MySQL CLI), select the database and run in order:
- `database/schema.sql`
- `database/seed.sql`

If you already have the database and need confession photo/video support, run:
- `database/add_confession_media.sql`

## 4. Configuration

- Copy `config.local.php.example` to `config.local.php` in the project root.
- Set `app.url` to your site URL and `db.*` to your cPanel MySQL details.

## 5. Admin login

- Default: **admin@qnect.local** / **password**
- Change this immediately in production (e.g. update `admin` table password hash).

## 6. Clean URLs

The included `.htaccess` enables clean URLs. Ensure mod_rewrite is enabled and AllowOverride is allowed.

## 7. PWA

- `manifest.json` and `sw.js` are at project root.
- Add `assets/icons/icon-192.png` and `icon-512.png` for install icon (optional).

## 8. SEO

- Edit `robots.txt` and `sitemap.xml` and replace `https://yoursite.com` with your domain.
