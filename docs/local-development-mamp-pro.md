# Local Development with MAMP PRO

## Goal

Run WordPress locally through MAMP PRO and React locally through Vite.

## Local URLs

- CMS/Admin: `http://shawarma-cms.local/wp-admin`
- WP REST API: `http://shawarma-cms.local/wp-json`
- React frontend: `http://localhost:5173`

## Step 1 — Create project folder

```bash
mkdir -p ~/Sites/piping-hot-shawarma
cd ~/Sites/piping-hot-shawarma
```

## Step 2 — Create WordPress folder

```bash
mkdir wordpress
```

Install WordPress into `~/Sites/piping-hot-shawarma/wordpress` so it contains `wp-admin/`, `wp-content/`, `wp-includes/`, `wp-config.php`.

## Step 3 — Create MAMP PRO host

Suggested values:

```txt
Host name: shawarma-cms.local
Document root: /Users/YOUR_USER/Sites/piping-hot-shawarma/wordpress
PHP: 8.2 or 8.3
Database: shawarma_local
```

Why: this gives WordPress a clean local domain instead of a random port URL.

## Step 4 — Install WordPress

Open `http://shawarma-cms.local` and complete WordPress installation. Do not reuse production passwords locally.

## Step 5 — Create empty headless theme

Create `wordpress/wp-content/themes/headless-empty/` with `style.css`, `index.php`, `functions.php`.

`style.css`:
```css
/*
Theme Name: Headless Empty
Author: Bohdan Didenko
Version: 1.0.0
*/
```

`index.php`:
```php
<?php
echo 'Headless CMS for Piping Hot Shawarma.';
```

`functions.php`:
```php
<?php
add_action('template_redirect', function () {
    if (!is_admin() && !wp_is_json_request()) {
        wp_redirect('http://localhost:5173', 302);
        exit;
    }
});
```

Activate the theme in WP Admin → Appearance → Themes.

## Step 6 — Create frontend

```bash
cd ~/Sites/piping-hot-shawarma
npm create vite@latest frontend -- --template react-ts
cd frontend
npm install
npm run dev
```

Create `frontend/.env.local`:
```env
VITE_WP_API_URL=http://shawarma-cms.local/wp-json
```
