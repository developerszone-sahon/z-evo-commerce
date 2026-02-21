# Homepage Migration (Work -> Laravel Blade) Runbook

## Purpose
This file records what has been migrated from the static prototype in `work/home/home.html` into Laravel Blade views under `resources/views/frontend/`.

If power/internet disconnects or another agent continues this work later, follow the steps below to avoid confusion and to keep **existing features working**.

## Current Goal
- Keep all previous features/logic working.
- Move homepage sections into Blade partials under `resources/views/frontend/sections/`.
- Use a single frontend layout at `resources/views/frontend/layouts/app.blade.php` that includes header/footer.

## Project Objective (Business)
- Match the demo UI/UX and behavior: https://script.viserlab.com/visermart/demo/
- Make the homepage and global layout (header/footer) fully dynamic from admin where possible.
- Ensure guest checkout (COD) works end-to-end.
- Enforce stock so out-of-stock items cannot be purchased.
- Prepare a clear admin feature roadmap for managing homepage sections, footer/header assets, product SEO meta, and reports.

## Paths (Authoritative)
- Static prototype: `work/home/home.html`
- Assets source: `work/home/assets/`
- Public assets target: `public/assets/`
- Frontend layout: `resources/views/frontend/layouts/app.blade.php`
- Layout partials:
  - `resources/views/frontend/layouts/partials/header.blade.php`
  - `resources/views/frontend/layouts/partials/footer.blade.php`
- Homepage view: `resources/views/frontend/home.blade.php`
- Homepage sections: `resources/views/frontend/sections/*.blade.php`
- Frontend partials (modals/sidebars/menu): `resources/views/frontend/partials/*.blade.php`

## Completed Work (So Far)

### 1) Assets synced
- Synced `work/home/assets/` -> `public/assets/` using rsync.
- No deletions.

### 2) Frontend layout wired
- `resources/views/frontend/layouts/app.blade.php` now:
  - Loads CSS from `public/assets/...`
  - Includes `frontend.layouts.partials.header` and `frontend.layouts.partials.footer`
  - Has `@yield('content')`
  - Supports `@stack('styles')` and `@stack('scripts')`

Additional quick wins applied:
- `resources/views/frontend/layouts/app.blade.php`
  - Favicon now uses `GeneralSetting->favicon` when available.

### 3) Homepage page uses frontend layout
- `resources/views/frontend/home.blade.php` now extends `frontend.layouts.app`.
- Header/footer are NOT directly included in `home.blade.php` (layout includes them).

### 4) Created frontend partials (to avoid missing include errors)
Created under `resources/views/frontend/partials/`:
- `category-menu.blade.php`
- `quick-view-modal.blade.php`
- `login-modal.blade.php`
- `cart-sidebar.blade.php`
- `wishlist-sidebar.blade.php`

### 5) Created/updated frontend sections
Created under `resources/views/frontend/sections/`:
- `hero-banner.blade.php`
- `flash-sale.blade.php`
- `categories.blade.php`
- `featured-products.blade.php`
- `best-selling.blade.php`
- `service-section.blade.php`
- `top-brands.blade.php`
- `recently-viewed.blade.php`

Updated `resources/views/frontend/home.blade.php` to include:
- `frontend.sections.top-brands`
- `frontend.sections.recently-viewed`
- `frontend.sections.categories`
- `frontend.sections.best-selling`

## Known Gaps / TODO Next

## Status Summary (As of last update)
### Working
- Homepage loads using `resources/views/frontend/home.blade.php` and `frontend.layouts.app`.
- Featured/Flash/Best-selling product cards were aligned to current Product model fields:
  - Image uses `product->image?->image`
  - Price uses `new_price`/`old_price`

### Partially Dynamic (Needs finishing)
- Header/ ফুটার কিছু অংশ ডাইনামিক করা হয়েছে/করা হচ্ছে:
  - Header logo: uses `GeneralSetting->dark_logo` fallback to static.
  - Footer logo/contact/copyright/social were wired to shared variables, with fallback to static.

### Known Risks
- Some admin forms/DB migrations appear out of sync (example: Social Media admin form expects `link` and `color`, but the `social_media` migration file in this workspace shows only `title`, `icon`, `status`).
  - Action: verify actual DB schema on the running environment and add a migration if missing columns.

## Authoritative Data Sources (What feeds the frontend)
### Global shared variables (AppServiceProvider)
- `generalsetting` from `general_settings` (active row)
- `contact` from `contacts` (active row)
- `socialicons` from `social_media` (active rows)
- `sidecategories`, `menucategories` from `categories`

Frontend layout/partials rely on these being present:
- Header: `resources/views/frontend/layouts/partials/header.blade.php`
- Footer: `resources/views/frontend/layouts/partials/footer.blade.php`

## Implementation Plan (Handoff-ready)

### Phase 0 — Sanity & Safety
- Do not delete `public/assets`.
- Prefer adding migrations instead of editing old migrations.
- After route/view changes:
  - clear caches safely (route/view/config) if needed.

### Phase 1 — Make header/footer fully admin-driven (No new tables)
Goal: all global assets/text come from existing admin modules.

1) General Settings (already exists)
- Data: `general_settings`
- Must drive:
  - `white_logo`, `dark_logo`, `favicon`
  - `copyright`

2) Contact info
- Data: `contacts`
- Must drive:
  - address, phone, email

3) Social media
- Data: `social_media`
- Must drive:
  - icon class, link/url

Required fixes:
- If DB is missing columns that admin UI expects:
  - add migration to `social_media` for `link` and `color` (nullable) and backfill data.

4) Payment footer image
- Current: hardcoded image in footer.
- Recommended: add `payment_image` (string, nullable) to `general_settings` and update admin form to upload it.

Deliverables:
- Header/footer have zero hardcoded business info (only fallbacks).

### Phase 2 — Homepage becomes fully dynamic (Admin-driven)
Goal: `frontendHome()` supplies all data used by homepage sections and admin can control visibility and content.

1) Data that already exists
- Banners (`banners` table): used for hero slider.
- Homepage collections (`homepage_collections` table): used for collections section.

2) Data that must be added
- Featured category slider
  - Current: takes latest 12 categories.
  - Recommended admin ability: choose featured categories and ordering.
  - Implementation options:
    - Add `is_featured` boolean + `featured_sort_order` on `categories`.
    - OR create `featured_categories` table.

- Promo banners (3 tiles)
  - Current: hardcoded.
  - Recommended: create `promo_banners` table:
    - title, image, link, sort_order, status

- Flash sale timer + products
  - Recommended tables:
    - `flash_sales`: title, start_time, end_time, status
    - `flash_sale_products`: flash_sale_id, product_id, sort_order

- Featured products / Best selling products
  - Use existing product flags where possible (e.g. `feature_product`, `topsale`).
  - Ensure controller passes:
    - `$featured_products`
    - `$flash_sale_products`
    - `$best_selling_products`

Deliverables:
- Homepage renders without placeholder images where data exists.
- Admin can toggle sections and control content.

### Phase 3 — Product SEO meta (Admin)
Goal: product page meta should not be static.

DB changes (recommended):
- `products.meta_title` nullable
- `products.meta_description` already exists
- `products.og_image` nullable

Admin changes:
- Product create/edit: SEO tab

Frontend:
- product details page should fill:
  - `<title>`
  - meta description
  - og:image

### Phase 4 — Stock enforcement + Variants
Goal: cannot purchase out-of-stock; variant stock respected.

Minimum enforcement (no variants):
- On add-to-cart and checkout, block if `products.stock <= 0`.
- On order success, decrement stock with DB transaction.

Variant-ready approach (recommended):
- Create `product_variants` table:
  - product_id, size_id, color_id, sku, price, stock, image
- Cart items include variant keys.
- Validation uses variant stock.

### Phase 5 — Guest checkout + COD smoke test
Goal: complete purchase without login.

Required:
- A guest checkout route/method that does not require auth.
- Order table supports guest data (nullable customer_id, store guest info in order).
- COD payment method enabled.

Smoke test checklist:
- Browse homepage
- Open product details
- Add to cart
- Go to cart
- Proceed to checkout as guest
- Place COD order
- Verify success page and order saved
- Verify stock decremented

### Phase 6 — Courier integration + reports (Roadmap)
Deliverable: define courier module interface and required report fields.
- Order export
- Delivery status sync
- Courier performance report

## Admin Feature Checklist (What must exist)
- General Settings
  - Logos + Favicon + Copyright
  - Payment image (recommended)
- Contact info manager
- Social media manager (icon + link)
- Homepage manager
  - Hero banners
  - Promo banners
  - Flash sale schedule + products
  - Section toggles + sorting
- Product manager
  - SEO meta
  - Stock/variants

## Testing Checklist (Quick)
- Homepage loads (no Blade errors)
- Header links render (no RouteNotFound)
- Images render (no default.png everywhere)
- Add to cart works
- Cart page loads
- Guest checkout works
- Stock blocks out-of-stock

### A) Extract remaining homepage sections
From `work/home/home.html`, migrate into `resources/views/frontend/sections/`:
- Categories section
- Best selling section
- Any remaining product blocks / promo blocks

Then replace inline markup in `resources/views/frontend/home.blade.php` with `@include('frontend.sections....')`.

Homepage sections migrated additionally:
- `promo-banners` -> `resources/views/frontend/sections/promo-banners.blade.php` (included in `frontend/home.blade.php`)
- `winter-sale` -> `resources/views/frontend/sections/winter-sale.blade.php` (included in `frontend/home.blade.php`)
- `collections` -> `resources/views/frontend/sections/collections.blade.php` (included in `frontend/home.blade.php`)

Next homepage sections to migrate (from `work/home/home.html`):
- Any remaining offer/product blocks after Winter Sale (if not covered by `collections`)

### D) Pages migrated from `work/home/othere/`
Migrated into `resources/views/frontend/pages/` (all extend `frontend.layouts.app`):
- `about-us.html` -> `pages/about-us.blade.php`
- `contact.html` -> `pages/contact.blade.php`
- `products.html` -> `pages/products.blade.php`
- `product details.html` -> `pages/product-details.blade.php`
- `categories.html` -> `pages/categories.blade.php`
- `main_categories.html` -> `pages/main-categories.blade.php`
- `subcategory.html` -> `pages/subcategory.blade.php`
- `track-order.html` -> `pages/track-order.blade.php`
- `login.html` -> `pages/auth/login.blade.php`
- `register.html` -> `pages/auth/register.blade.php`
- `backpacks.html` -> `pages/backpacks.blade.php`

Pending pages to migrate next:
- `catpopup.html` -> likely a partial/component (not a full page)

### B) Ensure data variables match existing controllers
- Use existing variables passed by current controllers.
- If new data needed, add later via controller/route.

### C) Verify routes used in Blade
Some new Blade files reference routes like:
- `products.category`, `products.brand`, `products.show`, etc.
If route names differ in this project, align them later.

## Safety Rules
- Do NOT delete existing public assets.
- Prefer creating new Blade partials and wiring them gradually.
- Keep changes reversible.
