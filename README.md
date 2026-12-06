# OnRunTime – Network traffic analysis dashboard

> *Projet Réseaux : site vitrine et tableau de bord d'analyse de trames réseau (PHP / MySQL / Chart.js).*

School project (NFactory, December 2020 – January 2021). OnRunTime is a fictional
network-analysis company: the site has a landing page, an "About us" page, user
accounts, and a dashboard that pulls captured network frames from an API, stores them
in MySQL and charts them.

The brief (kept as a comment at the top of `dashboard.php`) was to display the frames as
logs (IPs, TTL, time, ports, protocol…) and to chart the number of frames per protocol,
lost TTL and failed requests.

## Context and team

Group project. The "About" page credits four team members: Sahel Julienne, Kristen Jamet,
Younès Bessa and Maxime Kock Bouabid.

The work-in-progress history (December 2020 – January 2021) was first kept in a separate
`OnRunTime` repository, one branch per team member. It is merged into this repository's
history: the "final commit" (15 January 2021) has those branches as parents, so
`git log --graph` shows who wrote which part (m02xime: login/sign-up modals and password
reset; 222-LL: homepage; Younes Bessa: About page, styles, carousel, logs and charts).

## Features

- **Landing and About pages** (`index.php`, `about.php`): company presentation, team
  carousel, server locations.
- **Contact form** in the footer of every page, saved to the `ort_message` table
  (handled in `inc/header.php`).
- **Accounts** via a Bootstrap modal with AJAX forms:
  - sign-up (`ajax/inscription.php`): unique username/e-mail, `password_hash`, auto-login;
  - login by username **or** e-mail (`ajax/connexion.php`);
  - forgotten password (`ajax/forgot_password.php`): sends a recovery link with a
    per-user token through SMTP (PHPMailer); `recovery.php` lets the user set a new
    password and rotates the token.
- **Dashboard** (`dashboard.php`, logged-in users only), driven by `assets/js/main.js`:
  - fetches the frames JSON from the course API, posts it to `ajax/logs.php`, which
    inserts every frame into `ort_trams` and returns all stored frames;
  - three Chart.js charts: frames per protocol (ICMP / UDP / TLSv1.2 / TCP), frames per
    checksum status, and summed TTL per checksum status;
  - a log table (date, protocol, status, source IP, destination IP), with UNIX timestamps
    converted to dates and hex IPs converted to dotted IPv4.

## Tech stack

- PHP 8.1+ (procedural, PDO + MySQL), tested on PHP 8.4
- PHPMailer 7 (Composer)
- jQuery 3.8, Bootstrap 3.4.1 + 4.6.2 + 5.3 (all loaded from CDNs, see limitations), Chart.js 2.9.4
- HTML/CSS

## Project structure

```
index.php, about.php      public pages
dashboard.php             frames dashboard (requires login)
recovery.php              password reset page (link from the recovery e-mail)
logout.php
ajax/                     JSON endpoints: connexion, inscription, forgot_password, logs
inc/
  config.example.php      DB + SMTP settings template (copy to inc/config.php)
  pdo.php                 PDO connection (reads the config)
  function.php            helpers: validation, small SQL helpers (insert/select/update/delete)
  header.php / footer.php layout, login/sign-up modal, contact form
assets/                   CSS, JS (main.js), images
database.sql              MySQL schema (tables ort_users, ort_message, ort_trams)
MCD.drawio                early data-model draft (does not match the final tables)
```

## Running locally

Requirements: PHP 8.1 or later (tested on 8.4) with `pdo_mysql`, MySQL/MariaDB, Composer
(XAMPP, MAMP or WAMP work fine).

```bash
composer install                 # installs PHPMailer into vendor/
mysql -u root -p < database.sql  # or import database.sql in phpMyAdmin
cp inc/config.example.php inc/config.php   # then edit DB / SMTP settings
php -S localhost:8000            # or put the folder in htdocs/
```

Open <http://localhost:8000>.

If `inc/config.php` is missing, the defaults from `inc/config.example.php` are used
(database `onruntime` on `localhost`, user `root`, empty password), which matches a
stock XAMPP install. The SMTP block is only needed for the forgotten-password e-mail.

There is no admin UI; the `role` column accepts `abonne` (default) or `admin`.

## Limitations / known issues

- **The frames API is gone.** The dashboard fetches
  `https://floriandoyen.fr/resources/frames.php` (provided by the teacher); it no longer
  responds, so the dashboard has no data unless you point `main.js` at another source
  returning the same JSON format.
- Each click on "Afficher les logs" inserts the whole frame list again (no de-duplication),
  and `ajax/logs.php` does not check that the user is logged in.
- Pages load three Bootstrap versions (3.4.1, 4.6.2 and 5.3) from CDNs because the layout
  depends on how they override each other; Bootstrap 3 is end-of-life. `index.php`
  also embeds a second `<html>` document inside the layout.
- The password-reset token is generated with `rand()` and never expires.
- Student project, not production code: minimal error handling, no CSRF protection.
