# Shkolla Digjitale Gjilan — Website

A complete website for **Shkolla Digjitale Gjilan**, built with **PHP + MySQL + Tailwind CSS**, modelled on the architecture and design language of:

- https://shkolladigjitale.com/
- https://www.shkolladigjitaleprizren.com/
- https://digitalschool.edu.mk/

The site is in **Albanian**, fully responsive, and ready to drop into any LAMP/WAMP/XAMPP environment.

---

## What's included

| Page | File | Description |
|---|---|---|
| Home | `index.php` | Hero, stats, about teaser, courses, testimonials, blog teaser |
| About | `about.php` | Story, mission/vision/values, why us, team |
| Courses | `courses.php` | Detailed listing of all 4 age-tier programs + FAQ |
| Blog list | `blog.php` | Article grid with category filters |
| Blog post | `blog-post.php` | Single article view with sharing |
| Contact | `contact.php` | Contact form (saves to DB) + info cards + map placeholder |
| Register | `register.php` | Multi-section registration form (saves to DB) |
| Admin | `admin/index.php` | Minimal HTTP-Basic-protected viewer for submissions |

All pages share `includes/header.php` and `includes/footer.php`.

---

## Quick start (XAMPP / WAMP / MAMP)

1. **Copy the folder** into your web root:
   ```
   C:\xampp\htdocs\shkolla-digjitale-gjilan\
   ```
2. **Start Apache + MySQL** from the XAMPP control panel.
3. **Create the database**:
   - Open phpMyAdmin → `http://localhost/phpmyadmin`
   - Click **Import**, choose `database/schema.sql`, and run.
   - (Or via CLI: `mysql -u root -p < database/schema.sql`)
4. **Edit DB credentials** in [config/db.php](config/db.php) if your MySQL user isn't the default `root` / empty password.
5. **Open in browser**:
   ```
   http://localhost/shkolla-digjitale-gjilan/
   ```

---

## Folder structure

```
shkolla-digjitale-gjilan/
├── index.php              # Home
├── about.php
├── courses.php
├── blog.php
├── blog-post.php
├── contact.php
├── register.php
├── .htaccess              # Basic Apache hardening + caching
├── config/
│   └── db.php             # PDO connection + helpers
├── includes/
│   ├── header.php         # Top nav, mobile menu, head tags
│   └── footer.php         # CTA strip, footer, scripts
├── assets/
│   ├── css/custom.css     # Extras beyond Tailwind
│   ├── js/main.js         # Mobile menu, reveal-on-scroll, counters
│   └── images/            # Drop your photos/logo here
├── database/
│   └── schema.sql         # Tables + seed data
├── admin/
│   └── index.php          # Submissions viewer (HTTP Basic auth)
└── README.md
```

---

## Database tables

- **courses** – the 4 programs (8-11, 12-14, 14-16, 16-18)
- **instructors** – team members (with placeholder names)
- **testimonials** – alumni success stories
- **blog_posts** – news / articles
- **stats** – the 4 number tiles on the home page
- **registrations** – form submissions from `register.php`
- **contact_messages** – submissions from `contact.php`
- **site_settings** – key/value store for phone, email, address, social URLs, hero text

You can edit anything via phpMyAdmin — no code changes required.

---

## What you'll customize

### 1. Text & contact info
Open phpMyAdmin → `site_settings` table → edit the rows for `phone`, `email`, `address`, `facebook`, `instagram`, `linkedin`, `youtube`, `hero_tagline`, `hero_subtitle`.

### 2. Courses, blog, team, testimonials, stats
Edit the corresponding tables — the site reads everything live from the DB.

### 3. Images
Drop your real photos into `assets/images/` (logo, team headshots, course banners, blog hero images). The course/blog/instructor tables already have an `image` column — set it to e.g. `assets/images/course1.jpg`, then update the relevant templates to render `<img src="<?= e($row['image']) ?>">` instead of the placeholder gradient blocks.

### 4. Admin credentials
**Important:** before deploying, open [admin/index.php](admin/index.php) and change:
```php
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'change-me-now');
```

### 5. Logo
The "SD" badge in the header/footer is a CSS placeholder. Replace it with an `<img>` tag pointing at your actual logo file in `assets/images/`.

---

## Tailwind in production

For development this site loads Tailwind from a CDN (`cdn.tailwindcss.com`) — that's why no build step is needed. For production:

1. Install the Tailwind CLI: `npm install -D tailwindcss`
2. Create `tailwind.config.js` matching the colors defined inline in `includes/header.php`
3. Build a single `assets/css/tailwind.css` and swap the `<script>` tag for a `<link>`.

---

## Security notes

- All DB queries use **PDO prepared statements** — no SQL injection.
- All output is escaped with `e()` (htmlspecialchars) — no XSS.
- The admin uses HTTP Basic Auth as a stopgap. For real production, build a `sessions` + `users` table and a proper login screen.
- The `.htaccess` blocks direct access to `*.sql` and `db.php`.
- Before deploying publicly: change DB credentials, change admin credentials, and disable `display_errors` in `php.ini`.

---

## License

Free to use, modify, and customize for Shkolla Digjitale Gjilan. Built with care from scratch — no licensed templates.
