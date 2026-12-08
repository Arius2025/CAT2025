# CAT ASN 2027 — Project Working Rules & UI/UX Guardrails

Every developer and AI agent modifying pages, components, CSS, or layouts in this repository **MUST** follow these standards and pass `composer ui:check` before committing or deploying.

## 1. Single Source of Truth for Shared UI Primitives
- Global layout & component primitives live in `resources/views/layouts/partials/app_theme_styles.blade.php` and `public/themes/engine.css`.
- **NEVER** reuse a page-local CSS class (defined inside `@push('styles')` of another Blade file) in a new page. Promote shared classes (e.g. `.cat-panel`, `.cat-mode-tag`, `.cat-badge-soft`, `.btn-cat-primary`, `.btn-cat-ghost`) into `app_theme_styles.blade.php` first.
- Every card/panel container (`.cat-panel`, `.apple-glass-card`, `.guide-card`, `.admin-card`, `.sscasn-portal-card`) **MUST** have at least `1rem` (`16px`) internal padding on mobile and `min-width: 0; max-width: 100%;`.
- Because `layouts/app.blade.php` already wraps `@yield('content')` in `<main class="container">`, nested `.container` children MUST NOT add redundant horizontal padding on mobile (`main.container > .container { padding-left: 0; padding-right: 0; }`).

## 2. Mobile-First Layout, Typography & Zero-Truncation Rules
- **Zero horizontal overflow** at `390x844` (`document.documentElement.scrollWidth <= window.innerWidth`).
- **NEVER** use `text-truncate` on multi-word domain metadata (`Pendidikan`, `Lokasi Penempatan`, `Target Aktif`, `Persyaratan`) — use clean wrapping (`line-height: 1.4; overflow-wrap: break-word;`).
- For KPI stat cards in 2-column mobile grids, separate numeric values from unit labels (`20` + `Jabatan`, `4,468` + `Kursi`) on a flex baseline rather than cramming both into a giant monospace `h3`.
- Tables on mobile must either fit cleanly inside `300px` with compact responsive headers/padding (`.guide-table`) or sit inside `.table-responsive` with `overflow-x: auto; max-width: 100%;` inside a `min-width: 0` card.

## 3. Forms, Selects & Filter Grids
- **NEVER** place 2 action buttons (`Cari` + `Reset`, `Filter` + `Reset`) inside `col-md-1` or `col-lg-1` — always allocate at least `col-md-2` / `col-lg-2` (or full balanced 12-column rows) so buttons never overlap adjacent inputs or `<select>` elements.
- Keep `select.form-select:not([multiple]):not([size])` single-line (`height: 46px`, `appearance: none`, `::picker-icon { display: none !important; }`) so Chromium never renders a second-line `▼` triangle.
- Interactive controls and buttons on mobile must keep tap targets `>= 40–44px` and inputs `font-size: 16px` (`<= 767.98px`) to prevent iOS zoom.

## 4. Bootstrap 5.3 Validity, Contrast & Zero-Flash Theme Hydration
- **NEVER** use non-existent Bootstrap 5.3 opacity utilities (`bg-opacity-15`, `bg-opacity-20`, `bg-opacity-30`, etc. — Bootstrap 5.3 only provides `10`, `25`, `50`, `75`, `100`). Prefer `.cat-badge-soft` variants (`--primary`, `--success`, `--warning`, `--danger`, `--muted`).
- Ensure WCAG AA (`>= 4.5:1`) contrast in both Light (`light-pro`, `one-ui`, `apple-glass`, `pixel-ui`) and Dark (`dark-pro`, `nothing-os`) themes, including Chart.js legends/ticks and dark gradient headers (`.profile-header`).
- **Zero-Flash Theme Rule**:
  - Keep the blocking pre-paint theme script in `resources/views/layouts/partials/app_head_assets.blade.php` and inline theme CSS tokens on `html[data-theme], body[data-theme]` in `app_theme_styles.blade.php`.
  - Sync theme selection to both `localStorage.cat_theme` and cookie `cat_theme` (read by `AppServiceProvider` for SSR).
  - **NEVER** animate `body` from `opacity: 0` on page entrance (`.page-enter`), and do not leave static `background-color` transitions enabled during boot (`html.cat-theme-booting`).

## 5. Livewire v4 & Alpine Integrity
- **NEVER** load an external `alpinejs` CDN script alongside `@livewireScripts` (Livewire v4 bundles Alpine + `Alpine.navigate`; duplicate Alpine breaks `Alpine.navigate.disableProgressBar`).
- Keep `public/vendor/livewire/manifest.json` and static Livewire JS assets published (`php artisan livewire:publish --assets`) so Nginx serves them with HTTP 200.

## 6. Mandatory Pre-Commit & Pre-Deploy Gate
Before committing or deploying any UI/UX change, ALWAYS run:
```bash
composer ui:check
```
This executes `php scripts/ui_guard.php` and `php artisan view:cache`. Any UI change must also be verified in a real browser at desktop (`1280x800`) and mobile (`390x844`) with **0 console errors** and **0 failed HTTP requests**.
