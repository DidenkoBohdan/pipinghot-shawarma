# 00 — Start Here

This folder is the long-term memory for Codex App and for the developer.

Before working on the project, read these files in this order:

1. `project-overview.md`
2. `architecture.md`
3. `local-development-mamp-pro.md`
4. `wordpress-backend.md`
5. `frontend-architecture.md`
6. `api-spec.md`
7. `deployment.md`
8. `github-actions.md`
9. `codex-workflow.md`
10. `mvp-20-step-plan.md`

## What this project is

This is a headless restaurant ordering website. WordPress is used as CMS/admin/API. React is used as the public website.

The business owner should not edit code. The owner should use WordPress Admin to add/edit dishes, update prices, mark dishes unavailable, see pickup orders, and change order statuses.

The customer should use the React site to browse menu, add dishes to cart, choose pickup date/time, and submit order without online payment.

## MVP priority

Do not overbuild. First make this flow work:

Menu → Dish modal → Cart → Pickup time → Customer details → Submit order → Thank you page → Order appears in WP Admin.
