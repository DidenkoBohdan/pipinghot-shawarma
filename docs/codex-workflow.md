# Codex App Workflow

## Goal

Use Codex as a coding assistant, not as the only developer.

## Good task example

```txt
Read AGENTS.md and docs/api-spec.md.
Implement GET /shawarma/v1/menu endpoint in wordpress/wp-content/plugins/shawarma-core/includes/rest-menu.php.
Do not change frontend files.
After implementation, explain how to test it locally.
```

## Bad task example

```txt
Build the whole project.
```

## Recommended task size

Ask Codex to do one small feature at a time: folder structure, one endpoint, one React component, cart store, checkout validation, one bug fix.

## Review process

Every time Codex changes code:
1. Read the diff.
2. Check if it touched unexpected files.
3. Run local commands.
4. Test manually in browser.
5. Commit only when you understand the change.

## Commit message style

Use this format:

```txt
type: short imperative summary
```

Examples:

```txt
feat: add headless WordPress theme
fix: preserve REST access during theme redirect
docs: document engineering standards
review: address checkout validation feedback
```

Common types: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`, `ci`, `build`, `perf`, `review`.

## Useful commands

```bash
cd frontend
npm install
npm run dev
npm run lint
npm run format:check
npm run build
npm run typecheck
```

```bash
git status
git diff
git add .
git commit -m "docs: update project workflow"
```

## Suggested prompts

Folder setup:
```txt
Read AGENTS.md and docs/architecture.md. Create the initial frontend folder structure described in docs/frontend-architecture.md. Do not implement business logic yet.
```

API wrapper:
```txt
Create src/shared/api/http.ts using native fetch. Follow docs/frontend-architecture.md. Do not use Axios.
```

Cart store:
```txt
Create Zustand cart store in src/features/cart/store/cartStore.ts. Use TypeScript. Include addItem, removeItem, updateQuantity, clearCart, subtotal.
```

WordPress endpoint:
```txt
Implement POST /shawarma/v1/orders. Validate input, recalculate total on backend, and create pickup_order post. Use WordPress sanitization functions.
```
