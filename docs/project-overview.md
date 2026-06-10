# Project Overview — Piping Hot Shawarma

## Business goal

Create a website for a shawarma business where customers can order food for pickup. This MVP does not need online payment. It only needs order submission and pickup scheduling.

## Why headless WordPress + React

WordPress gives the business owner a familiar admin panel. React gives full control over the customer interface and allows a custom dark restaurant-dashboard style UI.

In a normal WordPress site, the WordPress theme renders HTML pages. In this headless project, WordPress mostly stores data and exposes it through REST API. React renders the public website.

## Users

### Customer
Needs to view menu, filter by categories, customize dishes, add items to cart, choose pickup date/time, enter contact details, submit order, and see confirmation.

### Business owner
Needs to manage dishes, manage dish categories, see orders, see pickup time, change order status, and optionally receive email notification for new orders.

### Developer
Needs to work locally with MAMP PRO + Vite, keep code in GitHub, use GitHub Actions for checks, deploy frontend to Cloudflare Pages, and deploy WordPress plugin/theme to WP hosting.

## MVP pages

Frontend pages: `/`, `/menu`, `/cart`, `/checkout`, `/thank-you/:orderId`, `/order-status/:orderId`, `/privacy-policy`, `/terms`, `*` 404.

Admin/CMS objects: Dishes, Dish categories, Pickup orders, Pickup settings/slots.

## Design direction

Dark restaurant POS/dashboard-inspired UI.

Suggested colors:
- Background: `#1F1D2B`
- Surface: `#252836`
- Secondary surface: `#2D303E`
- Border: `#393C49`
- Text: `#FFFFFF`
- Muted text: `rgba(255,255,255,.6)`
- Accent: coral/orange, around `#EA7C69`

Fonts: Advent Pro for display, Roboto or system fallback for body/UI.
