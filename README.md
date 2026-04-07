# Slide Tackle — Laravel 8 Website + Admin Panel

## Quick Start (XAMPP / WAMP / Laragon)

### Step 1 — Place the project
Copy `slide-tackle-laravel` folder into your server root:
- **XAMPP**: `C:/xampp/htdocs/slide-tackle-laravel`
- **WAMP**: `C:/wamp64/www/slide-tackle-laravel`
- **Laragon**: `C:/laragon/www/slide-tackle-laravel`

### Step 2 — Import Database
Open **PHPMyAdmin** → SQL tab → paste contents of `slide_tackle.sql` → click **Go**

### Step 3 — Run Setup
Open terminal/cmd inside the project folder and run:

**Windows:**
```
setup.bat
```

**Mac/Linux:**
```
bash setup.sh
```

Or manually:
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan storage:link
```

### Step 4 — Configure .env
Open `.env` and set:
```
APP_URL=http://localhost/slide-tackle-laravel
DB_DATABASE=slide_tackle
DB_USERNAME=root
DB_PASSWORD=          # your MySQL password if any
```

### Step 5 — Visit
| URL | Description |
|-----|-------------|
| `http://localhost/slide-tackle-laravel` | Website homepage |
| `http://localhost/slide-tackle-laravel/admin` | Admin panel |

### Admin Login
```
Email:    admin@slidetackle.com
Password: Admin@1234
```
> Change this after first login → Admin → Settings → Change Password

---

## How It Works (No /public needed)
The root `index.php` and `.htaccess` automatically forward all requests
to `public/index.php` so you never need to type `/public` in the URL.

---

## Admin Panel Sections
| Section | Features |
|---------|----------|
| Dashboard | Stats overview + recent enquiries |
| Services | Full CRUD + deliverables per service |
| Projects / Work | Portfolio with images, tags, featured toggle |
| Clients | Grouped by Club / League / Venue / International |
| Testimonials | Add/edit with featured toggle |
| Blog / Insights | HTML content editor, featured article |
| Why Us Points | Homepage bullet points |
| Process Steps | Homepage "How We Work" steps |
| Team Members | Photos + bios |
| Enquiries | Status tracking + WhatsApp/email reply |
| Site Settings | All text, stats, contact info, social links |
| Change Password | Secure admin password update |

---

## Troubleshooting
| Problem | Fix |
|---------|-----|
| White/blank page | Run `php artisan key:generate` |
| Database error | Check DB credentials in `.env` |
| Images not showing | Run `php artisan storage:link` |
| 500 error | Set `APP_DEBUG=true` in `.env` temporarily |
| Folder listing shows | Make sure `mod_rewrite` is enabled in Apache |
