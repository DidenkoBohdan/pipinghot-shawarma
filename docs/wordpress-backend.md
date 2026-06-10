# WordPress Backend

## Goal

Build WordPress as CMS/API/admin panel.

## Plugin folder

```txt
wordpress/wp-content/plugins/shawarma-core/
  shawarma-core.php
  includes/
    post-types.php
    taxonomies.php
    meta-boxes.php
    rest-menu.php
    rest-orders.php
    rest-slots.php
    admin-columns.php
    notifications.php
    cors.php
    helpers.php
  assets/admin.css
```

## Main plugin file

`shawarma-core.php`:
```php
<?php
/**
 * Plugin Name: Shawarma Core
 * Description: Menu, pickup orders, and REST API for headless shawarma ordering.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }
define('SHAWARMA_CORE_PATH', plugin_dir_path(__FILE__));
require_once SHAWARMA_CORE_PATH . 'includes/post-types.php';
require_once SHAWARMA_CORE_PATH . 'includes/taxonomies.php';
require_once SHAWARMA_CORE_PATH . 'includes/meta-boxes.php';
require_once SHAWARMA_CORE_PATH . 'includes/rest-menu.php';
require_once SHAWARMA_CORE_PATH . 'includes/rest-orders.php';
require_once SHAWARMA_CORE_PATH . 'includes/rest-slots.php';
require_once SHAWARMA_CORE_PATH . 'includes/admin-columns.php';
require_once SHAWARMA_CORE_PATH . 'includes/notifications.php';
require_once SHAWARMA_CORE_PATH . 'includes/cors.php';
```

## Custom Post Types

### `dish`
One menu item. Fields: title, description, featured image, price, available, spicy level, options, add-ons.

### `pickup_order`
One customer order. Fields: customer name, phone, email optional, pickup date/time, items JSON, total, status, notes.

Order statuses: `new`, `accepted`, `preparing`, `ready`, `completed`, `cancelled`.

## Taxonomy

`dish_category`: Shawarma, Combo, Sides, Drinks, Sauces.

## REST endpoints

Namespace: `/shawarma/v1`

- `GET /shawarma/v1/menu`
- `GET /shawarma/v1/slots?date=YYYY-MM-DD`
- `POST /shawarma/v1/orders`
- `GET /shawarma/v1/orders/{id}/status`

## Why custom endpoint for order creation

Do not let frontend directly create arbitrary WordPress posts. The custom endpoint validates order data, validates slots, recalculates total on server, creates `pickup_order`, sends notification, and returns confirmation.

## Validation rules

Order must have customer name, phone, pickup date/time, at least one item, valid dish IDs, positive quantities. Never trust price from frontend.

## CORS

Allow only trusted origins:
- local: `http://localhost:5173`
- staging: `https://staging.pipinghotshawarma.com`
- production: `https://pipinghotshawarma.com`

## Email notifications

On new order, send an email to the business owner with customer name, phone, pickup time, items, total, notes, and admin link.

## Security notes

Sanitize input, escape admin output, validate REST request data, do not expose private customer data through public endpoints.
