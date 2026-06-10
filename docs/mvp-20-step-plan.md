# MVP 20-Step Plan

## Phase 1 — Repository and local setup

1. Create GitHub repository `piping-hot-shawarma`.
2. Create local project folder `~/Sites/piping-hot-shawarma`.
3. Install WordPress locally through MAMP PRO using host `shawarma-cms.local`.
4. Create empty theme `headless-empty` because WordPress requires an active theme.
5. Create plugin `shawarma-core` for all backend logic.

## Phase 2 — WordPress data model

6. Register custom post type `dish`.
7. Register taxonomy `dish_category`.
8. Register custom post type `pickup_order`.
9. Add meta fields/admin fields: price, availability, pickup date/time, order status, items JSON.
10. Add admin columns for orders so owner can quickly see customer, phone, pickup time, and status.

## Phase 3 — REST API

11. Create `GET /shawarma/v1/menu`.
12. Create `GET /shawarma/v1/slots`.
13. Create `POST /shawarma/v1/orders`.
14. Add validation and server-side price calculation.

## Phase 4 — React frontend

15. Create Vite + React + TS app.
16. Add routing and basic pages: Home, Menu, Cart, Checkout, Thank You, 404.
17. Build cart with Zustand.
18. Build checkout form with React Hook Form + Zod.

## Phase 5 — Deployment

19. Configure GitHub Actions and Cloudflare Pages.
20. Deploy staging, test, then production.

Release path:
```txt
feature branch → PR → develop → staging → PR → main → production
```
