# Noir & Gold Café — showcase website

**Live (static preview):** https://beniaminsloboziansaibeli.github.io/TehniciWeb/

A five-page website for a café (home, our story, menu, experience, reservations & contact), built for the **Web Techniques** course at the Technical University of Moldova (UTM). It started as plain HTML/CSS/JS and grew a PHP backend for table reservations and an admin panel.

- Semantic, accessible HTML (headings linked via `aria-labelledby`)
- Hand-written CSS, no framework, responsive design
- JavaScript for the home page interactions, menu filtering, an EN/RO language switcher and AJAX forms
- PHP backend: reservation form with server-side validation, JSON storage, admin panel

**Stack:** HTML5 · CSS3 · JavaScript · PHP 8

## PHP reservations backend

- `reserve.php` renders the reservation form and handles the `POST`. Every field is validated on the server (name, phone format, optional e-mail, date not in the past, time within opening hours 07:00–22:00, 1–12 guests, a known seating area, note ≤ 300 characters).
- Valid reservations are appended to `data/reservations.json` under an exclusive file lock (`flock`), so parallel submissions don't overwrite each other.
- The form is progressively enhanced: `js/ajax-form-handler.js` submits it with `fetch`, and the server answers with JSON (`helpers/ajax.php`) — field errors are shown inline without a page reload. Without JavaScript the form falls back to a normal POST → redirect (`303`) → success message.
- `admin/` is a password-protected panel (sessions + CSRF tokens, `helpers/admin-auth.php`, `helpers/csrf.php`) to list, filter, confirm/cancel and export reservations to CSV (`helpers/reservations-handler.php`), and to manage the menu products stored in `data/products.json` (with image uploads).
- Shared header and footer live in `partials/`; settings (paths, opening hours, areas, admin credentials hash) in `config.php`.

The data in `data/` is fictional sample data.

## Run locally

Requires PHP 8.1+.

```bash
php -S localhost:8000
```

Then open http://localhost:8000. The admin panel is at http://localhost:8000/admin/login.php (demo credentials: `admin` / `admin123`, defined as a hash in `config.php` — change them before deploying anywhere).

## Static preview on GitHub Pages

GitHub Pages cannot run PHP, so the live link serves a static snapshot: `index.html`, `about.html`, `menu.html`, `experience.html` and `reserve.html` are generated from the PHP pages by

```bash
./scripts/build-static.sh
```

On the snapshot the reservation form shows a message explaining that bookings need the PHP server; everything else (navigation, menu, language switcher, animations) works the same.
