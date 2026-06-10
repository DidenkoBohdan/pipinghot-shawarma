# Frontend Architecture

## Folder structure

```txt
frontend/src/
  app/
    router.tsx
    providers.tsx
  pages/
    HomePage.tsx
    MenuPage.tsx
    CartPage.tsx
    CheckoutPage.tsx
    ThankYouPage.tsx
    OrderStatusPage.tsx
    PrivacyPolicyPage.tsx
    TermsPage.tsx
    NotFoundPage.tsx
  features/
    menu/
      api/menuApi.ts
      components/CategoryTabs.tsx
      components/DishCard.tsx
      components/DishModal.tsx
      components/MenuGrid.tsx
      types.ts
    cart/
      store/cartStore.ts
      components/CartDrawer.tsx
      components/CartItem.tsx
      components/QuantityControl.tsx
      types.ts
    checkout/
      api/ordersApi.ts
      api/slotsApi.ts
      components/CheckoutForm.tsx
      components/PickupDatePicker.tsx
      components/PickupTimeSlots.tsx
      validation.ts
      types.ts
  shared/
    api/http.ts
    components/Button.tsx
    components/Input.tsx
    components/Modal.tsx
    components/Spinner.tsx
    components/ErrorMessage.tsx
    styles/variables.css
    styles/global.css
  main.tsx
```

## Why this structure

`pages/` contains route-level screens. `features/` contains business modules. `shared/` contains reusable UI/API utilities. `app/` contains router and providers.

## HTTP client

Use native `fetch` through one wrapper in `src/shared/api/http.ts`.

```ts
const API_URL = import.meta.env.VITE_WP_API_URL;

type RequestOptions = RequestInit & { json?: unknown };

export async function apiFetch<T>(path: string, options: RequestOptions = {}): Promise<T> {
  const headers = new Headers(options.headers);
  if (options.json !== undefined) headers.set('Content-Type', 'application/json');
  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    headers,
    body: options.json !== undefined ? JSON.stringify(options.json) : options.body,
  });
  if (!response.ok) {
    const message = await response.text();
    throw new Error(message || `Request failed with status ${response.status}`);
  }
  if (response.status === 204) return undefined as T;
  return response.json() as Promise<T>;
}
```

## Zustand cart store

Use Zustand for cart only. Cart state: items, add item, remove item, update quantity, clear cart, subtotal selector.

## Forms

Use React Hook Form + Zod for checkout validation.

## Code quality tooling

Use ESLint and Prettier together:

- ESLint checks code quality, React rules, React Hooks rules, TypeScript-aware rules, React Refresh rules, and JSX accessibility rules.
- Prettier formats code consistently.
- `eslint-config-prettier` disables ESLint rules that conflict with Prettier formatting.
- The project uses ESLint flat config in `frontend/eslint.config.js`.
- The project does not use the full Airbnb preset by default. The selected stack is more compatible with modern Vite, TypeScript, ESLint flat config, and Prettier.

Recommended local commands:

```bash
npm run lint
npm run typecheck
npm run format:check
npm run build
```

Use Node 22 LTS for frontend work. The root `.nvmrc` points to Node 22.

For WebStorm:
- Enable ESLint using the project package in `frontend/node_modules`.
- Enable Prettier using the project package in `frontend/node_modules`.
- Use project-level `.editorconfig` settings.
- Do not commit `.idea` workspace settings.

## Environment files

Local `.env.local`:
```env
VITE_WP_API_URL=http://shawarma-cms.local/wp-json
```

Staging:
```env
VITE_WP_API_URL=https://cms-staging.pipinghotshawarma.com/wp-json
```

Production:
```env
VITE_WP_API_URL=https://cms.pipinghotshawarma.com/wp-json
```

## RTK Query decision

Do not add RTK Query at MVP start. Add it only if many endpoints and caching/invalidation become difficult.
