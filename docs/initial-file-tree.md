# Initial File Tree

Target structure:

```txt
piping-hot-shawarma/
  AGENTS.md
  README.md
  .gitignore
  docs/
  frontend/
    .env.example
    package.json
    vite.config.ts
    tsconfig.json
    index.html
    src/
      main.tsx
      app/
      pages/
      features/
      shared/
  wordpress/
    wp-content/
      themes/
        headless-empty/
          style.css
          index.php
          functions.php
      plugins/
        shawarma-core/
          shawarma-core.php
          includes/
  .github/workflows/
```

`.gitignore` suggestion:

```gitignore
frontend/node_modules/
frontend/dist/
frontend/.env.local
frontend/.env.*.local
wordpress/wp-config.php
wordpress/wp-content/uploads/
wordpress/wp-content/cache/
wordpress/wp-content/upgrade/
wordpress/wp-content/debug.log
.DS_Store
.idea/
.vscode/
```
