# Noir & Gold Café — showcase website

**Live (static preview):** https://beniaminsloboziansaibeli.github.io/TehniciWeb/

<p>
  <img src="docs/screenshots/desktop.webp" alt="Home page of Noir &amp; Gold Café on desktop: dark lounge photo, the headline “Noir Nights, Golden Mornings”, Explore Menu and Reserve a Table buttons" width="74%">
  <img src="docs/screenshots/mobile.webp" alt="The same home page on a phone, with the navigation under the logo and full-width buttons" width="22%">
</p>

A five-page website for a café (home, our story, menu, experience, reservations & contact), built for the **Web Techniques** course at the Technical University of Moldova (UTM). It started as plain HTML/CSS/JS and grew a PHP backend for table reservations and an admin panel.

- Semantic, accessible HTML (headings linked via `aria-labelledby`)
- Hand-written CSS, no framework, responsive design
- Optimised media: WebP images sized for their slots, a compressed background video with a poster, lazy loading below the fold
- JavaScript for the home page interactions, menu filtering, an EN/RO language switcher and AJAX forms
- PHP backend: reservation form with server-side validation, JSON storage, admin panel

**Stack:** HTML5 · CSS3 · JavaScript · PHP 8

## PHP reservations backend

- `reserve.php` renders the reservation form and handles the `POST`. Every field is validated on the server (name, phone format, optional e-mail, date not in the past, time within the opening hours, 1–12 guests, a known seating area, note ≤ 300 characters). Opening hours and seating areas come from `config.php`, the same settings the admin panel uses.
- Valid reservations are appended to `data/reservations.json` by `append_reservation()` (`helpers/reservations-handler.php`), which reads and writes under one exclusive file lock (`flock`), so parallel submissions don't overwrite each other.
- Spam and abuse protection: CSRF token on the form, a hidden honeypot field, and a per-IP limit (5 reservations per hour). The admin login is locked for 15 minutes after 5 failed attempts (`helpers/rate-limit.php`, IPs stored only as hashes).
- `data/`, `helpers/`, `partials/` and `config.php` cannot be opened from the browser: `.htaccess` files block them on Apache, and `router.php` does the same for PHP's built-in server.
- The form is progressively enhanced: `js/ajax-form-handler.js` submits it with `fetch`, and the server answers with JSON (`helpers/ajax.php`) — field errors are shown inline without a page reload. Without JavaScript the form falls back to a normal POST → redirect (`303`) → success message.
- `admin/` is a password-protected panel (sessions + CSRF tokens, `helpers/admin-auth.php`, `helpers/csrf.php`) to list, filter, confirm/cancel and export reservations to CSV (`helpers/reservations-handler.php`), and to manage the menu products stored in `data/products.json` (with image uploads).
- Shared header and footer live in `partials/`; settings (paths, opening hours, areas, admin credentials hash) in `config.php`.

The data in `data/` is fictional sample data.

## Run locally

Requires PHP 8.1+.

```bash
php -S localhost:8000 router.php
```

Then open http://localhost:8000. The admin panel is at http://localhost:8000/admin/login.php. Locally the demo login is `admin` / `admin123`; on a real server set the `ADMIN_USERNAME` and `ADMIN_PASSWORD_HASH` environment variables instead (see `config.php`).

## Static preview on GitHub Pages

GitHub Pages cannot run PHP, so the live link serves a static snapshot: `index.html`, `about.html`, `menu.html`, `experience.html` and `reserve.html` are generated from the PHP pages by

```bash
./scripts/build-static.sh
```

On the snapshot the reservation form shows a message explaining that bookings need the PHP server; everything else (navigation, menu, language switcher, animations) works the same.

## License

Code: MIT, see [LICENSE](LICENSE).
