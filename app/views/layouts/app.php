<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($metaTitle) ? \App\Helpers::e($metaTitle) : \App\Helpers::e($title ?? 'Qnect') ?></title>
    <meta name="description" content="<?= isset($metaDescription) ? \App\Helpers::e($metaDescription) : '' ?>">
    <?php if (!empty($canonical)): ?>
    <link rel="canonical" href="<?= \App\Helpers::e($canonical) ?>">
    <?php endif; ?>
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= isset($metaTitle) ? \App\Helpers::e($metaTitle) : \App\Helpers::e($title ?? 'Qnect') ?>">
    <meta property="og:description" content="<?= isset($metaDescription) ? \App\Helpers::e($metaDescription) : '' ?>">
    <meta property="og:url" content="<?= \App\Helpers::e(\App\Helpers::currentUrl()) ?>">
    <?php if (!empty($ogImage)): ?>
    <meta property="og:image" content="<?= \App\Helpers::e($ogImage) ?>">
    <?php endif; ?>
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= isset($metaTitle) ? \App\Helpers::e($metaTitle) : \App\Helpers::e($title ?? 'Qnect') ?>">
    <meta name="twitter:description" content="<?= isset($metaDescription) ? \App\Helpers::e($metaDescription) : '' ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        neutral: { 850: '#1a1a1a', 950: '#0d0d0d' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
    <?php if (!empty($faviconPath)): ?>
    <link rel="icon" href="<?= \App\Helpers::e(\App\Helpers::url($faviconPath)) ?>" type="image/x-icon">
    <?php else: ?>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>❓</text></svg>">
    <?php endif; ?>
    <link rel="manifest" href="<?= \App\Helpers::url('manifest.json') ?>">
    <meta name="theme-color" content="#171717">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('<?= \App\Helpers::url("sw.js") ?>').catch(() => {}));
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .tap-target { min-height: 44px; min-width: 44px; }
    </style>
</head>
<body class="bg-neutral-950 text-neutral-100 font-sans antialiased min-h-screen flex flex-col" x-data="{ mobileMenu: false, toast: null }" x-init="window.showToast = (msg, type) => { toast = { msg, type }; setTimeout(() => toast = null, 4000) }">
    <?php
    try {
        $layoutSettings = new \App\Models\Setting();
        if (!isset($logoPath)) { $logoPath = $layoutSettings->get('logo_path'); }
        if (!isset($faviconPath)) { $faviconPath = $layoutSettings->get('favicon_path'); }
        if (!isset($ogImage)) { $ogImage = $layoutSettings->get('og_image'); }
    } catch (\Throwable $e) {
        if (!isset($logoPath)) { $logoPath = null; }
        if (!isset($faviconPath)) { $faviconPath = null; }
        if (!isset($ogImage)) { $ogImage = null; }
    }
    $flashError = \App\Helpers::flash('error');
    $flashSuccess = \App\Helpers::flash('success');
    if ($flashError || $flashSuccess):
        $msg = $flashError ?: $flashSuccess;
        $type = $flashError ? 'error' : 'success';
    ?>
    <div x-data="{ open: true }" x-show="open" x-init="setTimeout(() => open = false, 4000)" class="fixed top-4 left-4 right-4 md:left-auto md:right-4 md:max-w-sm z-50">
        <div class="<?= $type === 'error' ? 'bg-red-900/95 text-red-100 border border-red-700' : 'bg-emerald-900/95 text-emerald-100 border border-emerald-700' ?> rounded-xl shadow-xl px-4 py-3 flex items-center gap-3">
            <span class="flex-shrink-0"><?= $type === 'error' ? '⚠️' : '✓' ?></span>
            <p class="flex-1"><?= \App\Helpers::e($msg) ?></p>
            <button @click="open = false" class="tap-target text-current opacity-70 hover:opacity-100">×</button>
        </div>
    </div>
    <?php endif; ?>

    <header class="sticky top-0 z-40 border-b border-neutral-800 bg-neutral-950/90 backdrop-blur supports-[backdrop-filter]:bg-neutral-950/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-14 sm:h-16">
            <a href="<?= \App\Helpers::url('/') ?>" class="flex items-center gap-2 tap-target">
                <?php if (!empty($logoPath ?? null)): ?>
                <img src="<?= \App\Helpers::e(\App\Helpers::url($logoPath)) ?>" alt="<?= \App\Helpers::e($siteName ?? '') ?>" class="h-8 sm:h-9 w-auto max-w-[140px] object-contain">
                <?php else: ?>
                <span class="text-lg sm:text-xl font-semibold text-white"><?= \App\Helpers::e($siteName ?? 'Qnect') ?></span>
                <?php endif; ?>
            </a>
            <nav class="flex items-center gap-1 sm:gap-2">
                <button @click="mobileMenu = !mobileMenu" class="md:hidden tap-target p-2 rounded-lg text-neutral-400 hover:text-white" aria-label="Menu">
                    <i class="fa fa-bars text-xl"></i>
                </button>
                <div class="hidden md:flex items-center gap-2">
                    <a href="<?= \App\Helpers::url('/categories') ?>" class="px-3 py-2 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Categories</a>
                    <a href="<?= \App\Helpers::url('/create') ?>" class="px-3 py-2 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Create Game</a>
                    <a href="<?= \App\Helpers::url('/confession') ?>" class="px-3 py-2 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Confession</a>
                    <?php if (!empty($_SESSION['user_id'])): ?>
                    <a href="<?= \App\Helpers::url('/dashboard') ?>" class="px-3 py-2 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Dashboard</a>
                    <form method="post" action="<?= \App\Helpers::url('/logout') ?>" class="inline"><?= \App\Helpers::csrfField() ?><button type="submit" class="px-3 py-2 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Log out</button></form>
                    <?php else: ?>
                    <a href="<?= \App\Helpers::url('/login') ?>" class="px-3 py-2 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Log in</a>
                    <a href="<?= \App\Helpers::url('/register') ?>" class="px-4 py-2 rounded-xl bg-white text-neutral-900 font-medium hover:bg-neutral-200 transition">Sign up</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
        <div x-show="mobileMenu" x-cloak class="md:hidden border-t border-neutral-800 bg-neutral-900/95"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="max-w-6xl mx-auto px-4 py-3 flex flex-col gap-1">
                <a href="<?= \App\Helpers::url('/categories') ?>" class="tap-target py-3 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Categories</a>
                <a href="<?= \App\Helpers::url('/create') ?>" class="tap-target py-3 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Create Game</a>
                <a href="<?= \App\Helpers::url('/confession') ?>" class="tap-target py-3 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Confession</a>
                <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="<?= \App\Helpers::url('/dashboard') ?>" class="tap-target py-3 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Dashboard</a>
                <form method="post" action="<?= \App\Helpers::url('/logout') ?>"><?= \App\Helpers::csrfField() ?><button type="submit" class="w-full text-left tap-target py-3 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Log out</button></form>
                <?php else: ?>
                <a href="<?= \App\Helpers::url('/login') ?>" class="tap-target py-3 rounded-lg text-neutral-300 hover:text-white hover:bg-neutral-800">Log in</a>
                <a href="<?= \App\Helpers::url('/register') ?>" class="tap-target py-3 rounded-lg bg-white text-neutral-900 font-medium text-center rounded-xl">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <?= $content ?? '' ?>
    </main>

    <footer class="border-t border-neutral-800 bg-neutral-900/50 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-neutral-500 text-sm">© <?= date('Y') ?> <?= \App\Helpers::e($siteName ?? 'Qnect') ?></p>
                <div class="flex gap-6">
                    <a href="<?= \App\Helpers::url('/privacy') ?>" class="text-neutral-500 hover:text-neutral-300 text-sm">Privacy</a>
                    <a href="<?= \App\Helpers::url('/terms') ?>" class="text-neutral-500 hover:text-neutral-300 text-sm">Terms</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
