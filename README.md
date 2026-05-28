# Real Spaces MVC Admin Panel

This project reorganizes the generated Real Spaces admin UI into a clean PHP-ready MVC structure while preserving the luxury real estate visual style.

## Structure

- `public/` - browser entry point and shared assets
- `routes/` - routing layer
- `app/controllers/` - request controllers
- `app/models/` - data/menu models, ready for future MySQL integration
- `app/views/layouts/` - shared page shells
- `app/views/components/` - reusable sidebar/navbar components
- `app/views/admin/` - admin-only page views
- `app/views/user/` and `app/views/host/` - separate module placeholders
- `config/` - backend configuration
- `database/` - future SQL/schema files

## Admin Pages

- Dashboard: `index.php?module=admin&page=dashboard`
- Properties: `index.php?module=admin&page=properties`
- Bookings: `index.php?module=admin&page=bookings`
- Users: `index.php?module=admin&page=users`
- Payments: `index.php?module=admin&page=payments`
- Reviews: `index.php?module=admin&page=reviews`
- Settings: `index.php?module=admin&page=settings`

## Run Locally

From the project root:

```bash
copy .env.example .env
composer install
php -S localhost:8000 -t public
```

Then open:

```
http://localhost:8000/index.php?module=admin&page=dashboard
```

## Notes

The generated pages were Tailwind-based, so the shared layout keeps Tailwind design tokens to avoid redesigning the UI. Bootstrap 5 is included in the layout for compatibility with the requested stack and future components.

## Environment Setup

This project uses `.env` for local credentials. Keep `.env` private and commit only `.env.example`.

Required values:

```bash
DB_HOST=localhost
DB_USER=root
DB_PASS=your-db-password
DB_NAME=rental_system1
```

## Screenshots

Add project screenshots manually in:

```bash
docs/screenshots/
```

Current screenshot names:

```bash
docs/screenshots/dashboard.png
docs/screenshots/properties.png
docs/screenshots/bookings.png
docs/screenshots/users.png
docs/screenshots/payments.png
docs/screenshots/reviews.png
docs/screenshots/settings.png
```

Replace any file with your own screenshot using the same name. Then reference them in this README like:

```md
![Admin Properties](docs/screenshots/properties.png)
```

## GitHub Upload

```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
git push -u origin main
```

Do not commit `.env`, `vendor/`, log files, or uploaded user files. They are ignored by `.gitignore`.

## Host Approval Email

The Users page is now a Host Approval page. It lists host users first, then opens a full detail panel through the View button. Approve and Reject update `users.host_status` and try to send an email.

Install PHPMailer once from the project root:

```bash
composer install
```

Set SMTP values in your environment before running PHP:

```bash
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM=your-email@gmail.com
```

If PHPMailer is not installed, the app falls back to PHP `mail()`, which usually needs mail settings in `php.ini`.
