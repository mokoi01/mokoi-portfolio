# Mokoi Portfolio

Portfolio website of **Kaka Kendra Nugraha (mokoi)** — junior programmer and Software Engineering (RPL) student at SMKN 1 Katapang.

Built with **Laravel 13** (Blade, PHP 8.3, MySQL) and **Tailwind CSS v4** through Vite. The site is a single, light, information-first page with four parts:

1. **Home** — intro, photo, Download CV + Contact me
2. **About me → Skills & tools → Journey** — profile, tech stack with logos, and a lifetime timeline of certificates
3. **Projects** — MiniShop, Kafe Senja, SimplePOS, SaBung, Djapang, Omnichat-FE, Kasku, Game, Jadwal Pelajaran (each with *Learn more*)
4. **Contact** — direct email/GitHub + a validated, rate-limited message form

## Features

- Bright, clean theme (white, `#00A7E1`, deep ink `#00171F`), responsive from 320px
- Scroll/load reveal animations (respects `prefers-reduced-motion`)
- English / Indonesian switcher (keeps the current section)
- Download CV: serves your own PDF from `public/cv/kaka-kendra-nugraha-cv.pdf` when present, otherwise generates a PDF CV from `config/portfolio.php`
- Contact form saved to the database, spam honeypot, 5 messages/minute throttle

## Editing content

Everything shown on the page comes from **`config/portfolio.php`**: profile, `stack` (logos in `public/images/logos/`), `projects`, `journey` (certificates with verification links) and `contact`. UI labels are in `resources/lang/en/ui.php` and `resources/lang/id/ui.php`.

To use your own CV, put it at `public/cv/kaka-kendra-nugraha-cv.pdf`.

## Running locally

```bash
composer install
cp .env.example .env
php artisan key:generate
# set your MySQL database in .env, then:
php artisan migrate
npm install
npm run build
php artisan serve
```

## Tests

```bash
php artisan test
```

## Deployment notes

The Laravel app needs PHP hosting (shared hosting with PHP 8.3 works: upload the project, point the document root to `public/`, run `composer install --no-dev` and `php artisan migrate`). Static hosting such as GitHub Pages cannot run PHP or the contact form.
