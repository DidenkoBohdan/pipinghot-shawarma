# AGENTS.md — Instructions for Codex App

This file is the main instruction file for Codex. Read it before making any changes.

## Project

Project name: Piping Hot Shawarma

Goal: build a headless WordPress + Vite + React + TypeScript website for a small shawarma pickup-ordering business.

The website is not a full ecommerce store yet. Online payment is not required for MVP. The main user flow is:

1. Customer opens menu.
2. Customer selects dishes.
3. Customer customizes dish options.
4. Customer adds items to cart.
5. Customer chooses pickup day and time.
6. Customer enters name and phone.
7. Customer submits order.
8. Business owner sees the order in WordPress Admin and changes status.

## Stack

Frontend:
- Vite
- React
- TypeScript
- React Router
- Zustand for local cart state
- Native fetch API through a small wrapper
- React Hook Form + Zod for checkout forms
- CSS modules or plain CSS files; no UI framework at MVP stage

Backend/CMS:
- WordPress as headless CMS
- Empty headless theme
- Custom plugin `shawarma-core`
- WordPress REST API
- Custom Post Types: `dish`, `pickup_order`
- Custom Taxonomy: `dish_category`

Deployment:
- Frontend: Cloudflare Pages preferred
- CMS/API: normal WordPress hosting with PHP + MySQL
- GitHub Actions for CI
- Staging and production branches/environments

## Important rules

- Do not use Axios unless explicitly requested.
- Use native `fetch` via `src/shared/api/http.ts`.
- Use Zustand only for cart/local UI state.
- Do not add RTK Query by default. Use it only if the app grows and needs more structured server-state caching.
- Keep backend business logic in the WordPress plugin, not in the theme.
- Keep the WordPress theme minimal and headless.
- Do not store secrets in the repository.
- Do not commit `.env.local`, real API keys, hosting credentials, or database dumps.
- Prefer small changes and readable code.
- Add comments only where they help a beginner understand why code exists.
- When adding a feature, update related docs in `/docs`.

## Engineering standards

- Follow modern WordPress, React, and TypeScript best practices.
- Keep a clear separation between UI, API access, and business logic.
- Treat BLL as the Business Logic Layer: business rules should live outside presentational UI components.
- Keep WordPress business logic in the `shawarma-core` plugin. The theme stays minimal and headless.
- Use semantic HTML, accessible interaction patterns, and SEO-friendly page structure.
- Write readable, component-based React code with explicit TypeScript types.
- Sanitize, validate, and escape data in WordPress/PHP. Never trust frontend input.
- Explain command-line, Git, WordPress/PHP, React, and TypeScript decisions while working so the developer can learn from the process.
- Recommend commit messages using the project commit style: `type: short summary`.
- Follow the detailed standards in `/docs/engineering-standards.md`.

## Working style for Codex

When asked to implement something:
1. Read `/docs/project-overview.md`.
2. Read `/docs/architecture.md`.
3. Read `/docs/engineering-standards.md`.
4. Read `/docs/api-spec.md`.
5. Read `/docs/deployment.md` if deployment is involved.
6. Make the smallest useful change.
7. Explain what files changed and why.
8. Tell the user what command to run next, including what the command and its flags mean.

## Local assumptions

Local frontend:
```bash
cd frontend
npm run dev
```

Local frontend URL: `http://localhost:5173`
Local WordPress CMS/API through MAMP PRO: `http://shawarma-cms.local`
Local WP REST API base: `http://shawarma-cms.local/wp-json`
