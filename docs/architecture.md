# Architecture

## High-level architecture

```txt
Customer Browser → Cloudflare Pages frontend → WordPress CMS/API on WP hosting → MySQL database
```

## Local architecture

```txt
Browser → Vite dev server at http://localhost:5173 → WordPress on MAMP PRO at http://shawarma-cms.local → Local MySQL
```

## Repository structure

```txt
piping-hot-shawarma/
  AGENTS.md
  README.md
  frontend/
  wordpress/
    wp-content/
      themes/headless-empty/
      plugins/shawarma-core/
  docs/
  .github/workflows/
```

## Why plugin, not theme

In WordPress, a theme controls presentation. A plugin controls functionality. Because this project is headless, WordPress should not render the public website. Backend logic belongs in `shawarma-core` plugin: custom post types, REST API endpoints, order creation, order validation, admin columns, email notifications.

The theme should be nearly empty. It exists only because WordPress requires an active theme.

## Frontend responsibilities

React handles visual UI, routing, menu display, cart state, checkout form, API calls, thank you page, and error states.

## Backend responsibilities

WordPress plugin handles storing dishes/orders, validating orders, checking pickup slots, exposing menu data, creating pickup orders, notifying owner, and giving owner WP Admin screens.

## State management choice

Use Zustand for cart and local UI state only. Do not store server menu data in Zustand.

## Server data choice

Start with native fetch functions: `getMenu()`, `getAvailableSlots()`, `createOrder()`. Do not add RTK Query at MVP stage. Add RTK Query only when caching/invalidation/loading states become painful.
