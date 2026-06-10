# Engineering Standards

This project should be built as a small, maintainable MVP first, while still following modern engineering practices.

## Core principles

- Prefer small, readable changes over large rewrites.
- Keep business rules separate from presentation code.
- Use explicit names that describe domain behavior: dish, cart item, pickup slot, pickup order.
- Avoid hidden coupling between frontend components and backend storage details.
- Update docs when a feature changes architecture, API shape, local setup, deployment, or developer workflow.

## Layers and BLL

BLL means Business Logic Layer.

Business logic answers questions like:
- Is this pickup slot valid?
- Is this dish available?
- What is the trusted order total?
- What data should be exposed publicly?
- What fields are required before an order can be created?

Frontend layering:
- `pages/`: route-level screens and page composition.
- `features/`: domain modules such as menu, cart, checkout, and orders.
- `shared/`: reusable UI, API helpers, styles, and generic utilities.
- API calls should go through `src/shared/api/http.ts` or feature-specific API files that use that wrapper.
- Presentational components should receive data through props and avoid owning business rules.
- Zustand is for local cart/UI state only, not server menu data.

WordPress layering:
- The theme is only a minimal headless shell.
- The `shawarma-core` plugin owns custom post types, taxonomies, meta fields, REST endpoints, validation, order creation, admin columns, notifications, and CORS.
- REST endpoints should delegate repeated logic to helper functions where it improves clarity.
- Backend must recalculate prices and validate availability instead of trusting frontend input.

## WordPress and PHP standards

- Check `ABSPATH` at the top of PHP files to prevent direct execution.
- Register hooks intentionally with `add_action` and `add_filter`.
- Sanitize incoming request values before using them.
- Validate data before writing posts or post meta.
- Escape data before rendering anything in WordPress Admin.
- Use WordPress APIs for posts, taxonomies, metadata, REST responses, and errors.
- Keep public REST responses minimal. Do not expose private customer data.
- Use clear capability checks for admin-only actions.
- Prefer simple functions and files grouped by responsibility over one large plugin file.

## React and TypeScript standards

- Use React components for UI composition and keep them focused.
- Use TypeScript types for API responses, cart items, checkout forms, and component props.
- Avoid `any` unless there is a strong reason and the reason is documented.
- Keep API response types close to the feature that consumes them.
- Use native `fetch` through the project wrapper. Do not add Axios unless explicitly requested.
- Use React Hook Form and Zod for checkout form validation.
- Keep side effects in hooks, API functions, or route-level components, not inside low-level UI components.
- Prefer accessible HTML controls before custom controls.

## Frontend tooling standards

- Use ESLint flat config for code-quality rules.
- Use TypeScript-aware ESLint rules for frontend source files.
- Use React, React Hooks, React Refresh, and JSX accessibility lint rules.
- Use Prettier for formatting, and keep formatting concerns out of ESLint with `eslint-config-prettier`.
- Do not use the full Airbnb preset by default. Airbnb is useful to know, but this project uses a lighter modern stack that works better with Vite, TypeScript, ESLint flat config, and Prettier.
- Use Node 22 LTS locally and in CI unless the project intentionally upgrades.
- Do not commit IDE-specific `.idea` settings. Prefer shared project files like `.editorconfig`, `.prettierrc.json`, and `eslint.config.js`.

## Accessibility

- Use semantic HTML: `main`, `section`, `article`, `nav`, `header`, `footer`, `button`, `form`, `label`.
- Keep heading levels logical and do not skip levels for styling.
- Every form input needs a visible label or an accessible label.
- Error messages should be connected to the relevant field where possible.
- Buttons should be real `button` elements, not clickable `div`s.
- Interactive UI must be keyboard usable.
- Modals and drawers should manage focus and provide an obvious close action.
- Images that communicate content need useful `alt` text. Decorative images should use empty `alt`.
- Color contrast should be readable on the dark restaurant UI.

## SEO

- Each page should have a meaningful title and meta description.
- Use one clear `h1` per page.
- Use semantic page structure so search engines and assistive tech can understand content.
- Prefer descriptive URLs and route names.
- Add Open Graph metadata when pages become shareable.
- Add structured data later for restaurant/business details and menu data when the MVP content stabilizes.
- Public pages should not depend on private customer data.

## Git commit style

Use a lightweight Conventional Commits style:

```txt
type: short imperative summary
```

Optional scope is allowed when it adds clarity:

```txt
type(scope): short imperative summary
```

Preferred types:
- `feat`: new user-facing or developer-facing feature.
- `fix`: bug fix.
- `docs`: documentation-only change.
- `style`: formatting-only change that does not affect behavior.
- `refactor`: code restructuring without behavior change.
- `test`: test additions or updates.
- `chore`: maintenance work that is not product behavior.
- `ci`: GitHub Actions or deployment pipeline change.
- `build`: dependency, bundling, or build configuration change.
- `perf`: performance improvement.
- `review`: changes made specifically from review feedback.

Examples:

```txt
feat: add headless WordPress theme
fix: preserve REST access during theme redirect
docs: document engineering standards
review: address checkout validation feedback
ci: add frontend build workflow
```

Commit summaries should be short, lowercase after the type, and should not end with a period.

## Teaching while building

When Codex recommends a command, explain:
- what the command does;
- what each important flag means;
- what files or state it changes;
- how to verify the result.

When Codex writes code, explain:
- which layer the code belongs to;
- why the file is placed there;
- what WordPress, PHP, React, or TypeScript concept is being used;
- how the change supports accessibility, SEO, security, or maintainability when relevant.
