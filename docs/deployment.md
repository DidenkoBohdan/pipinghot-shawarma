# Deployment

## Goal

Deploy frontend and backend separately.

Frontend: Cloudflare Pages. Backend: WordPress hosting with PHP + MySQL.

## Why separate hosting

Cloudflare Pages is excellent for static frontend apps like Vite/React. It does not host normal PHP/MySQL WordPress. WordPress must run on WordPress/shared hosting, managed WP hosting, or VPS.

## Recommended domain setup

```txt
pipinghotshawarma.com                 frontend production
staging.pipinghotshawarma.com         frontend staging
cms.pipinghotshawarma.com             WordPress production
cms-staging.pipinghotshawarma.com     WordPress staging
```

## Cloudflare Pages frontend

Settings for Vite:
```txt
Framework preset: Vite
Build command: npm run build
Build output directory: dist
Root directory: frontend
Production branch: main
```

## Staging strategy

Branches:
```txt
develop → staging
main    → production
```

Workflow:
1. Work in `feature/something`.
2. Open PR into `develop`.
3. CI runs.
4. Merge into `develop`.
5. Cloudflare Pages deploys staging.
6. Test staging.
7. Open PR from `develop` into `main`.
8. CI runs again.
9. Merge into `main`.
10. Cloudflare Pages deploys production.

## Why not deploy directly to production

Production is what real customers use. Staging gives a safe place to test menu, checkout, order creation, pickup slots, mobile layout, CORS, and WordPress API connection.

## Preview deployments

Use Cloudflare Pages preview deployments for feature branches/PRs.

```txt
feature/cart-ui → temporary preview URL
develop         → staging URL
main            → production URL
```

## Environment variables

Production:
```env
VITE_WP_API_URL=https://cms.pipinghotshawarma.com/wp-json
```

Staging:
```env
VITE_WP_API_URL=https://cms-staging.pipinghotshawarma.com/wp-json
```

## Backend deployment strategy

MVP simple strategy:
1. Upload `shawarma-core` plugin to production via SFTP.
2. Upload `headless-empty` theme via SFTP.
3. Activate plugin/theme in WP Admin.
4. Test API endpoints.

Later strategy: GitHub Actions + SFTP deploy, hosting Git deploy, or Composer-based WP management.

## Production release checklist

Before merging `develop` into `main`:
- CI is green.
- Staging frontend loads.
- Staging API works.
- Menu loads from staging CMS.
- Test order can be created.
- Order appears in WP Admin.
- Owner notification email works.
- Mobile layout tested.
- No console errors.
- CORS allows only staging/production domains.
- `.env` secrets are not committed.
