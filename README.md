# OnRunTime – Network traffic analysis dashboard

A small website for a fictional network-analysis company, with user accounts and a dashboard that imports captured network frames (TCP, UDP, TLS, ICMP) and turns them into charts and searchable logs.

**Live demo:** https://onruntime.demo.younesbessa.com (demo account in “Run it locally”, data resets nightly)

![Dashboard with the sample capture](docs/screenshots/main.png)

> School project (NFactory, December 2020 – January 2021), team of 4 — my role: About page, site styles, team carousel, frames import, logs and charts.

## Features

- **Dashboard** (logged-in users): "Afficher les logs" imports a network capture, stores each frame once, and shows key figures (frames, failed requests, TTL lost, distinct hosts) plus four charts: frames per protocol, frames per minute, checksum status and top destination ports.
- **Logs table**: date, protocol, source/destination IP and port, TTL, decoded detail (TCP flags, ICMP type, TLS record, UDP service) and checksum status, filterable by protocol or IP/port; failed requests are flagged.
- **Accounts** in a modal: sign-up, login by username or e-mail, "forgot password" with a single-use link that expires after 60 minutes.
- **Landing and About pages** (company presentation, team carousel, server locations) and a **contact form** in the footer of every page.
- Bundled **sample capture** (800 realistic frames from a simulated office LAN) replacing the course API, which no longer exists.

| Logs | Login |
| --- | --- |
| ![Logs table](docs/screenshots/logs.png) | ![Login modal](docs/screenshots/login.png) |

## Tech stack

**PHP 8.4 (procedural, PDO) · MariaDB / MySQL · Bootstrap 5.3 · Chart.js 4 · vanilla JS · PHPMailer · Docker**

## Run it locally

```bash
docker compose -f compose.demo.yaml up -d --build
```

Open <http://localhost:8080> and log in with the demo account **demo@example.com** / **demo-password**
(or create your own). On the dashboard, click **Afficher les logs** to import the sample capture.

Reset the demo data (e.g. nightly cron): `docker compose -f compose.demo.yaml exec app php bin/reset-demo.php`.

Without Docker (XAMPP/MAMP, PHP 8.1+ with `pdo_mysql`): `composer install`, create an empty `onruntime`
database, copy `inc/config.example.php` to `inc/config.php` if the defaults (root, no password) don't
fit, run `php bin/reset-demo.php`, then `php -S localhost:8000`.

Tests (password hashing, CSRF, login rate limit, reset tokens, frames endpoint) need an empty database
whose name ends with `_test`; they start PHP's built-in server themselves:
`DB_HOST=127.0.0.1 DB_USER=root DB_PASSWORD=… DB_NAME=onruntime_test php tests/run.php`.

## How it works

```
browser ── GET ──▶ ajax/frames.php ──▶ data/frames.json  (sample capture)
                         └──▶ or FRAMES_SOURCE_URL, fetched by the server (cached 5 min)
   │
   └── POST frames (JSON + CSRF) ──▶ ajax/logs.php ──▶ ort_trams (unique frame_hash)
                                          └──▶ stored frames ──▶ KPIs, Chart.js charts, logs table
```

The dashboard fetches the frames JSON (same format as the original course API), sends it to
`ajax/logs.php`, which validates each frame and inserts it with `INSERT IGNORE` on a SHA-1 of its
content, so clicking again only adds new frames. Stored frames come back to the browser, which decodes
hex IPs, TCP flags and ICMP types and draws the charts. Forms are protected by a session CSRF token,
logins and sign-ups are rate-limited per IP, and in demo mode (`APP_DEMO=1`) no e-mail is sent: the
"forgot password" form answers "e-mail disabled in demo".

<details><summary>Project structure</summary>

```
index.php, about.php      public pages
dashboard.php             frames dashboard (requires login)
recovery.php              password reset page (link from the recovery e-mail)
logout.php                POST + CSRF
ajax/
  connexion.php           login (rate-limited)
  inscription.php         sign-up
  forgot_password.php     sends the reset link (disabled in demo mode)
  frames.php              serves the sample capture data/frames.json
  logs.php                imports (de-duplicated) and returns stored frames, login required
inc/
  init.php                error handling, secure session, DB, helpers (included everywhere)
  config.example.php      settings read from environment variables
  function.php            escaping, validation, CSRF, rate limiting, reset tokens
  header.php, footer.php  layout, login modal, contact form (contact.php)
assets/                   CSS, JS (main.js), images
data/frames.json          sample capture (regenerate: php bin/generate-frames.php)
sql/schema.sql, seed.sql  tables and demo data
bin/reset-demo.php        wipe and reseed the database
Dockerfile, compose.demo.yaml
MCD.drawio                early data-model draft (does not match the final tables)
```
</details>

<details><summary>Configuration</summary>

Environment variables (see `.env.example`), or the same keys in `inc/config.php`:

| Variable | Default | Purpose |
| --- | --- | --- |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` | `localhost`, `3306`, `onruntime`, `root`, *(empty)* | MySQL / MariaDB connection |
| `APP_DEMO` | `0` (`1` in compose) | Demo mode: no e-mail sent |
| `FRAMES_SOURCE_URL` | empty | Optional http(s) URL of a frames JSON source, downloaded by the server (empty = bundled sample) |
| `RESET_TOKEN_TTL` | `60` | Password-reset link lifetime (minutes) |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_SECURE`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `SMTP_FROM` | *(empty)*, `465`, `ssl` | Recovery e-mails |
| `APP_PORT` | `8080` | Host port (compose only) |
</details>

## Notes

- The teacher's frames API (`floriandoyen.fr/resources/frames.php`) is offline; the bundled capture is generated (`bin/generate-frames.php`) in the same JSON format. Any other source returning that format can be set with `FRAMES_SOURCE_URL`; the server fetches it, so it needs no CORS.
- "TTL lost" is an estimate: hops are computed from the usual initial TTLs (64, 128, 255).

## Team & credits

Group project for the NFactory "Projet Réseaux" brief (kept at the top of `dashboard.php`). The About page credits
the four members: Sahel Julienne, Kristen Jamet, Younès Bessa and Maxime Kock Bouabid.

Work in progress was first kept in a separate `OnRunTime` repository, one branch per member; those branches are
merged into this history by the "final commit" of 15 January 2021, so `git log --graph` shows who wrote what:
m02xime (login/sign-up modal, password reset), 222-LL (homepage), Younes Bessa (About page, styles, carousel,
logs and charts). The later clean-up (security fixes, sample data, Bootstrap 5 migration, dashboard redesign,
Docker demo) is by Younes Bessa.
