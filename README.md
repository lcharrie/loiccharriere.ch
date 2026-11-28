# Loïc Charrière

Laravel 13 personal resume site. The single page (`/resume`) renders the resume as an interactive terminal built with [jQuery Terminal](https://terminal.jcubic.pl/). There is no database and no admin panel.

- `config/resume.php` holds the resume content (person, introduction, experience, projects, education, skills, languages, interests). It is the single source for the terminal, the server-rendered HTML and the JSON-LD.
- `resources/js/resume-content.js` reads that content from the JSON embedded in the page and shapes it for the terminal.
- `resources/js/resume.js` defines the terminal commands (`help`, `resume`, `contact`, `skills`, `compile`, …).
- `resources/views/resume.blade.php` holds the SEO metadata (canonical, Open Graph, JSON-LD), the semantic HTML version of the resume (visible without JavaScript, visually hidden otherwise), the ASCII art greeting and the HTML templates echoed by some commands.
- `resources/resume/` holds the PDF versions served at `/resume/{classic|dark|light}` with `X-Robots-Tag: noindex`. Replace those files to update the PDFs.
- `public/images/og-image.png` is the 1200×630 social sharing preview (a screenshot of the terminal).

The Ubuntu Mono font is self-hosted through `@fontsource/ubuntu-mono` and bundled by Vite.

The site sets no cookies (the session, cookie and CSRF middleware are removed from the `web` group). `App\Http\Middleware\SecurityHeaders` adds security headers to every response and a nonce-based Content Security Policy to HTML pages (skipped while the Vite dev server runs). `public/.htaccess` caches the fingerprinted `/build/assets` files for a year. `/sitemap.xml` is generated from `APP_URL` and `resume.last_updated`.

Accessibility: a skip link (shown on keyboard focus) reveals the text version, the terminal is a labelled region, focus is outlined and `prefers-reduced-motion` disables the typing delays and the progress bar animation.

## Setup

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
npm run build
```

Run `php artisan test --compact` for the application tests.

## Deployment

`.github/workflows/deploy.yml` checks the code style (Pint), audits Composer and npm dependencies for known vulnerabilities runs the tests and a Lighthouse audit (`lighthouserc.json`: accessibility and SEO must score at least 90, reports are uploaded as an artifact) on every push and pull request to `main`. On pushes to `main`, it builds a release (production Composer dependencies and compiled assets) and mirrors it to Infomaniak (`sites/loiccharriere.ch`) over SSH with rsync. `.github/deploy/release-filter` defines which files are shipped. The server's `.env` and `storage/` are never overwritten or deleted.

Dependabot (`.github/dependabot.yml`) opens weekly pull requests for Composer and npm updates (minor and patch versions grouped) and monthly ones for GitHub Actions.

Required GitHub secrets (in the `production` environment):

- `SSH_PRIVATE_KEY`: private key whose public key is authorized for the deploy user on the server.
- `SSH_KNOWN_HOSTS`: output of `ssh-keyscan 7g9f5.ftp.infomaniak.com`.

The site and the server's `php` CLI must run PHP 8.5, matching `PHP_VERSION` in the workflow. Before the first deployment, create `.env` on the server (with `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://loiccharriere.ch`, used for the canonical URL, and an `APP_KEY`).

In the Infomaniak Manager, enable the SSL certificate for both `loiccharriere.ch` and `www.loiccharriere.ch` and turn on "Force HTTPS". `public/.htaccess` then redirects `www.loiccharriere.ch` to `https://loiccharriere.ch` (301).