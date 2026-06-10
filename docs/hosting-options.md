# Hosting Options

## Frontend hosting

Preferred: Cloudflare Pages.

Reasons:
- free tier is enough for MVP;
- GitHub integration;
- Vite/React support;
- preview deployments;
- custom domains;
- rollbacks;
- good performance through Cloudflare network.

Alternatives: Vercel, Netlify, GitHub Pages.

## Backend WordPress hosting

Cloudflare Pages cannot host normal WordPress because WordPress needs PHP and MySQL.

Backend options:

### Option A — Cheap shared WordPress hosting
Best for MVP if owner needs normal WP Admin. Look for PHP 8.2+, MySQL/MariaDB, SSL, backups, SFTP/SSH, staging if possible, custom plugin upload.

### Option B — Managed WordPress hosting
More expensive but easier. Look for staging, backups, security, performance cache, plugin support.

### Option C — VPS
More control but more maintenance. Not recommended for first version unless you want server administration practice.

## Free backend warning

Free WordPress hosting often has serious limits: no custom plugins, ads, poor performance, unreliable email, no staging, no SSH, no custom domain, limited database access.

For a business order system, frontend can be free, but backend should usually be at least low-cost real WordPress hosting.
