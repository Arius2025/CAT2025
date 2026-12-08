---
trigger: always_on
description: Mandatory UI/UX, theming, mobile layout, Bootstrap 5.3, and Livewire v4 standards for CAT ASN 2027.
---

# CAT ASN 2027 — Mandatory UI/UX & Front-End Standards

Whenever creating a new page or editing any Blade view, CSS, theme, or JS in this project, you MUST enforce these rules:

1. **Global Primitives Only**: Never copy page-local CSS classes (from another view's `@push('styles')`) into a different view. Shared components (`.cat-panel`, `.cat-mode-tag`, `.cat-badge-soft`, `.cat-hero-surface`, `.btn-cat-primary`, `.btn-cat-ghost`) MUST live in `resources/views/layouts/partials/app_theme_styles.blade.php`.
2. **Card Padding & Container Safety**: Every card/panel (`.cat-panel`, `.apple-glass-card`, `.guide-card`, `.admin-card`, `.sscasn-portal-card`) MUST have `>= 1rem` internal padding on mobile and `min-width: 0; max-width: 100%;`. Do not double-pad nested `.container` inside `<main class="container">`.
3. **No Truncating Key Mobile Info**: Never use `text-truncate` on multi-word domain details (`Pendidikan`, `Lokasi`, `Target Aktif`, `Persyaratan`). Let text wrap cleanly (`line-height: 1.4; overflow-wrap: break-word;`).
4. **Filter Grid & Select Hygiene**: Never put 2 buttons (`Cari`/`Reset` or `Filter`/`Reset`) inside `col-md-1` or `col-lg-1` — use at least `col-md-2`/`col-lg-2`. Keep single-select `.form-select` at single-line `46px` height with `appearance: none` and `::picker-icon { display: none !important; }`.
5. **Valid Bootstrap 5.3 Classes & Contrast**: Never use invalid `bg-opacity-15`, `bg-opacity-20`, `bg-opacity-30`, etc. (only `10`, `25`, `50`, `75`, `100` exist in Bootstrap 5.3; prefer `.cat-badge-soft--*`). Verify contrast (`>= 4.5:1`) in both Light and Dark themes.
6. **Zero-Flash Theme Hydration**: Never remove the blocking pre-paint theme script in `app_head_assets.blade.php`, the `cat_theme` cookie SSR sync in `AppServiceProvider.php`, or the inline `html[data-theme], body[data-theme]` tokens in `app_theme_styles.blade.php`. Never animate `body` from `opacity: 0`.
7. **Livewire v4 / Alpine Single Instance**: Never add an external `alpinejs` CDN script alongside `@livewireScripts`. Keep `public/vendor/livewire/manifest.json` published.
8. **Mandatory Automated Gate**: Before committing or deploying any UI/UX change, run `composer ui:check` (`php scripts/ui_guard.php` + `php artisan view:cache`) and confirm exit code `0`.
