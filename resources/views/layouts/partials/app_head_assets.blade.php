<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>CAT ASN 2027 - Simulasi SSCASN BKN</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
@php
    $bootThemeRegistry = $themeRegistry ?? [];
    $bootServerSlug = $activeThemeSlug ?? 'dark-pro';
    $bootThemesMeta = [];
    foreach ($bootThemeRegistry as $slug => $meta) {
        $bootThemesMeta[$slug] = [
            'dark' => (bool) ($meta['dark'] ?? false),
            'bg' => (string) ($meta['preview']['bg'] ?? (($meta['dark'] ?? false) ? '#0f1115' : '#f8f9fc')),
            'css' => (string) ($meta['assets']['css'] ?? ''),
            'version' => (string) ($meta['version'] ?? '1.0'),
            'theme_color' => (string) ($meta['theme_color'] ?? '#0f1115'),
        ];
    }
    $bootServerMeta = $bootThemesMeta[$bootServerSlug] ?? ['dark' => true, 'bg' => '#0f1115', 'theme_color' => '#0f1115'];
@endphp
<script>
    (function () {
        var registry = @json($bootThemesMeta);
        var serverSlug = @json($bootServerSlug);
        var legacyMap = {
            'light': 'light-pro',
            'dark': 'dark-pro',
            'soft-blue': 'pixel-ui',
            'soft-green': 'one-ui',
            'soft-purple': 'pixel-ui',
            'apple-glass-light': 'apple-glass',
            'apple-glass-dark': 'apple-glass',
            'one-ui-light': 'one-ui',
            'one-ui-dark': 'one-ui'
        };
        var stored = '';
        try { stored = localStorage.getItem('cat_theme') || ''; } catch (e) {}
        var normalized = legacyMap[stored] || stored;
        var active = Object.prototype.hasOwnProperty.call(registry, normalized) ? normalized : serverSlug;
        if (!Object.prototype.hasOwnProperty.call(registry, active)) {
            active = Object.prototype.hasOwnProperty.call(registry, 'dark-pro') ? 'dark-pro' : (Object.keys(registry)[0] || 'dark-pro');
        }
        var meta = registry[active] || { dark: false, bg: '#f8f9fc', css: '', version: '1.0', theme_color: '#f8f9fc' };
        var bsTheme = meta.dark ? 'dark' : 'light';
        var root = document.documentElement;
        root.classList.add('cat-theme-booting');
        root.setAttribute('data-theme', active);
        root.setAttribute('data-bs-theme', bsTheme);
        root.style.colorScheme = bsTheme;
        root.style.backgroundColor = meta.bg || (meta.dark ? '#0f1115' : '#f8f9fc');
        window.__CAT_BOOT_THEME = { slug: active, meta: meta };
        try {
            document.cookie = 'cat_theme=' + encodeURIComponent(active) + '; path=/; max-age=31536000; SameSite=Lax';
        } catch (e) {}
    })();
</script>
<style>
    html.cat-theme-booting,
    html.cat-theme-booting body,
    html.cat-theme-booting * {
        transition: none !important;
    }
</style>

<!-- PWA -->
<link rel="manifest" href="/manifest.webmanifest?v=20261008-4">
<meta name="theme-color" content="{{ $bootServerMeta['theme_color'] }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="apple-touch-icon" href="/icons/icon-192.png?v=20261008-4">
<link rel="icon" type="image/png" href="/icons/favicon.png?v=20261008-4">
<link rel="shortcut icon" href="/favicon.ico?v=20261008-4">
<link rel="preload" as="image" href="/icons/icon-192.png?v=20261008-4" type="image/png">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">

<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
