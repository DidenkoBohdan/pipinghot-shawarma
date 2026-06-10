# GitHub Actions

## Goal

Use GitHub Actions to check code before deployment: install dependencies, run TypeScript check, build frontend, optionally check WordPress plugin PHP syntax.

## Branches

```txt
main      production
develop   staging
feature/* work branches
```

## Basic frontend CI

File: `.github/workflows/frontend-ci.yml`

```yaml
name: Frontend CI
on:
  pull_request:
  push:
    branches: [main, develop]
jobs:
  frontend:
    runs-on: ubuntu-latest
    defaults:
      run:
        working-directory: frontend
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with:
          node-version: 22
          cache: npm
          cache-dependency-path: frontend/package-lock.json
      - run: npm ci
      - run: npm run build
```

## TypeScript check

Add in `frontend/package.json`:
```json
{ "scripts": { "typecheck": "tsc --noEmit" } }
```

Then add to workflow:
```yaml
- run: npm run typecheck
```

## PHP syntax check

File: `.github/workflows/wordpress-plugin-ci.yml`

```yaml
name: WordPress Plugin CI
on:
  pull_request:
  push:
    branches: [main, develop]
jobs:
  php-syntax:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      - run: find wordpress/wp-content/plugins/shawarma-core -name "*.php" -print0 | xargs -0 -n1 php -l
```

## GitHub environments

Create environments `staging` and `production` in repository settings.

Suggested:
- staging: allowed branch `develop`, no required reviewer.
- production: allowed branch `main`, required reviewer if your GitHub plan/repository visibility supports it.

Why: environments separate deployment variables/secrets and make deployment history clearer.
