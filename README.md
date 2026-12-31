# Mokoi Portfolio

Portfolio website of **Kaka Kendra Nugraha (mokoi)** — Junior Full-Stack Developer and Software Engineering (RPL) student at SMKN 1 Katapang, graduating 2027.

Built with **Laravel 13** (Blade, PHP 8.3, MySQL) and **Tailwind CSS v4** through Vite. The site is a single, light, information-first page:

1. **Home** — greeting, name, role, photo, Download CV + Contact me
2. **About** — profile, facts, then two sub-blocks: **Skills** (tech stack with logos, each linking to its official docs) and **Journey** (four SMK milestones, 2024–2027, earlier schools in one footnote)
3. **Projects** — one tab for the 9 web projects and one for the 10 certificates
4. **Contact** — direct email/GitHub plus a validated, rate-limited message form

The navbar has four centred links: Home, About, Projects, Contact.

## Features

- Bright, clean theme (white, `#00A7E1`, deep ink `#00171F`), responsive from 320px
- One typeface: **Plus Jakarta Sans**, self-hosted (variable, latin + latin-ext) in `public/fonts/`
- Scroll reveal that respects `prefers-reduced-motion`
- English / Indonesian switcher (keeps the current section)
- **Projects**: the *Web* tab is default. Each project shows a screenshot or a monogram tile, then Problem, Solution, Role, Stack, a demo button and a GitHub link. Nine projects — SaBung, SimplePOS, Kafe Senja, MiniShop, Kasku, Omnichat-FE, Djapang, Jadwal Pelajaran, Game — of which two have screenshots and all but one have a repository.
- **Certificates**: cover image only (no PDF downloads), max 4 shown at once with a *See all* button, plus a *Verify* link where the issuer provides one
- Download CV: serves your own PDF from `public/cv/kaka-kendra-nugraha-cv.pdf` when present, otherwise generates a PDF CV from `config/portfolio.php`
- **Tech stack**: every card is a link to the official documentation or home page (MDN for HTML/CSS, php.net, Laravel docs for Blade, react.dev, MySQL docs, git-scm, docs.github.com, Figma help).
- **Footer**: name, role, location, copyright and a back-to-top link only — no email or GitHub link (those live in Contact).

## Editing content

Everything shown on the page comes from **`config/portfolio.php`**: `profile` (including `about`, `facts`, `previous_schools`), `journey` (4 steps), `stack` (logos in `public/images/logos/`), `projects` (with `problem`, `solution`, `role`, `stack`, `link`, `demo`, `image`), `certificates` (covers in `public/certificates/covers/`) and `contact`. UI labels are in `resources/lang/en/ui.php` and `resources/lang/id/ui.php`.

- A project with `demo => null` renders a disabled *Demo soon* button, and one with `link => null` renders *Repo soon* — nothing invents a URL.
- A project with `image => null` renders a coloured monogram tile instead of an image.
- To use your own CV, put it at `public/cv/kaka-kendra-nugraha-cv.pdf`.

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

The suite covers the six sections and all six nav links, the single self-hosted font, the hero markup, the project cards and their labels, the certificate cap, the locale switch, the CV PDF and the contact form's validation, success, error and throttle states.

## Deployment notes

The Laravel app needs PHP hosting (shared hosting with PHP 8.3 works: upload the project, point the document root to `public/`, run `composer install --no-dev` and `php artisan migrate`). Static hosting such as GitHub Pages cannot run PHP or the contact form.
