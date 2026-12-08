<?php

declare(strict_types=1);

/**
 * Automated UI/UX & Front-End Guardrail for CAT ASN 2027.
 * Run via: composer ui:check  (or: php scripts/ui_guard.php)
 */

$root = dirname(__DIR__);
$errors = [];

$readFile = static function (string $relPath) use ($root, &$errors): string {
    $full = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
    if (!is_file($full)) {
        $errors[] = "[MISSING] Required file not found: {$relPath}";
        return '';
    }
    return (string) file_get_contents($full);
};

// 1. Collect all Blade files
$bladeFiles = [];
$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views', FilesystemIterator::SKIP_DOTS)
);
foreach ($it as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
        $bladeFiles[] = $file->getPathname();
    }
}

$hasLivewireScripts = false;
$externalAlpineHits = [];

foreach ($bladeFiles as $fullPath) {
    $rel = str_replace('\\', '/', substr($fullPath, strlen($root) + 1));
    $content = (string) file_get_contents($fullPath);
    $lines = preg_split("/\r\n|\n|\r/", $content) ?: [];

    if (str_contains($content, '@livewireScripts')) {
        $hasLivewireScripts = true;
    }

    foreach ($lines as $idx => $line) {
        $ln = $idx + 1;

        // Rule A: Duplicate external Alpine CDN alongside Livewire v4
        if (preg_match('/<script[^>]+alpinejs/i', $line)) {
            $externalAlpineHits[] = "{$rel}:{$ln}";
        }

        // Rule B: Invalid Bootstrap 5.3 bg-opacity-* classes (only 10, 25, 50, 75, 100 exist)
        if (preg_match('/\bbg-opacity-(15|20|30|35|40|45|60|65|70|80|85|90|95)\b/', $line, $m)) {
            $errors[] = "[BOOTSTRAP-OPACITY] Invalid class '{$m[0]}' in {$rel}:{$ln} (use .cat-badge-soft--* or bg-opacity-10/25).";
        }

        // Rule B2: No internal developer debug notes in user-facing UI copy
        if (preg_match('/tanpa\s+Livewire|filter\s+GET\s+biasa/i', $line)) {
            $errors[] = "[COPY-HYGIENE] Internal developer note found in user-facing view {$rel}:{$ln}.";
        }
    }

    // Rule C: Multi-button filter actions squeezed into col-md-1 / col-lg-1
    if (preg_match('/class="[^"]*\bcol-(?:md|lg|xl)-1\b[^"]*(?:filter-actions|d-flex)[^"]*"[^>]*>.*?<(?:button|a)\b.*?<(?:button|a)\b/is', $content)) {
        $errors[] = "[FILTER-GRID] Narrow col-*-1 container holds multiple action buttons in {$rel} (use col-md-2/col-lg-2+).";
    }
}

if ($hasLivewireScripts && !empty($externalAlpineHits)) {
    foreach ($externalAlpineHits as $hit) {
        $errors[] = "[ALPINE-COLLISION] External Alpine CDN script found at {$hit} while @livewireScripts is active.";
    }
}

// 2. Verify global CSS primitives & zero-flash theme rules
$themeStyles = $readFile('resources/views/layouts/partials/app_theme_styles.blade.php');
$headAssets = $readFile('resources/views/layouts/partials/app_head_assets.blade.php');
$engineCss = $readFile('public/themes/engine.css');

if ($themeStyles !== '') {
    $requiredPatterns = [
        'cat-panel global padding' => '/\.cat-panel\s*\{[^}]*padding\s*:/s',
        'cat-mode-tag global pill' => '/\.cat-mode-tag\s*\{/',
        'cat-badge-soft global badge' => '/\.cat-badge-soft\s*\{/',
        'select picker-icon guard' => '/::picker-icon\s*\{[^}]*display\s*:\s*none/s',
        'inline light-pro html tokens' => '/html\[data-theme="light-pro"\]/',
        'nested container mobile guard' => '/main\.container\s*>\s*\.container\s*\{/',
    ];
    foreach ($requiredPatterns as $label => $regex) {
        if (!preg_match($regex, $themeStyles)) {
            $errors[] = "[DESIGN-SYSTEM] Missing required global rule ({$label}) in resources/views/layouts/partials/app_theme_styles.blade.php.";
        }
    }

    // Check no opacity: 0 on body pageFadeIn
    if (preg_match('/@keyframes\s+pageFadeIn\s*\{[^}]*opacity\s*:\s*0\b/s', $themeStyles)) {
        $errors[] = "[THEME-FLASH] @keyframes pageFadeIn animates body from opacity: 0 in app_theme_styles.blade.php.";
    }

    // Brace balance check inside <style> blocks
    if (preg_match_all('/<style[^>]*>(.*?)<\/style>/is', $themeStyles, $styleBlocks)) {
        $cssOnly = implode("\n", $styleBlocks[1]);
        $open = substr_count($cssOnly, '{');
        $close = substr_count($cssOnly, '}');
        if ($open !== $close) {
            $errors[] = "[CSS-SYNTAX] Unbalanced braces in app_theme_styles.blade.php (<style> open={$open}, close={$close}).";
        }
    }
}

if ($headAssets !== '' && !str_contains($headAssets, '__CAT_BOOT_THEME')) {
    $errors[] = "[THEME-FLASH] Missing pre-paint __CAT_BOOT_THEME script in resources/views/layouts/partials/app_head_assets.blade.php.";
}

if ($engineCss !== '') {
    $open = substr_count($engineCss, '{');
    $close = substr_count($engineCss, '}');
    if ($open !== $close) {
        $errors[] = "[CSS-SYNTAX] Unbalanced braces in public/themes/engine.css (open={$open}, close={$close}).";
    }
    if (!str_contains($engineCss, '::picker-icon')) {
        $errors[] = "[SELECT-GUARD] Missing ::picker-icon rule in public/themes/engine.css.";
    }
    foreach (['.start-page-hero', '.coach-hero', '.rank-summary', '.leader-mode-stat', '.theme-preview-card'] as $selector) {
        if (!str_contains($engineCss, $selector)) {
            $errors[] = "[THEME-HARMONY] Missing global harmonization selector '{$selector}' in public/themes/engine.css.";
        }
    }
}

// 3. Verify static Livewire manifest exists (prevents Nginx 404)
if (!is_file($root . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'livewire' . DIRECTORY_SEPARATOR . 'manifest.json')) {
    $errors[] = "[LIVEWIRE-ASSETS] Missing public/vendor/livewire/manifest.json. Run: php artisan livewire:publish --assets";
}

if (!empty($errors)) {
    fwrite(STDERR, "UI/UX Guardrail FAILED (" . count($errors) . " issue(s)):\n");
    foreach ($errors as $err) {
        fwrite(STDERR, " - {$err}\n");
    }
    exit(1);
}

echo "UI/UX Guardrail PASSED (" . count($bladeFiles) . " Blade views + global theme CSS + Livewire assets verified).\n";
exit(0);
