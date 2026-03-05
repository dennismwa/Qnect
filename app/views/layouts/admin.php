<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? \App\Helpers::e($title) : 'Admin' ?> - Qnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } } }</script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-neutral-100 text-neutral-900 font-sans antialiased min-h-screen">
    <?php
    $flashError = \App\Helpers::flash('error');
    $flashSuccess = \App\Helpers::flash('success');
    $showFlash = $flashError || $flashSuccess;
    $flashMsg = $flashError ?: $flashSuccess;
    $flashIsError = (bool) $flashError;
    ?>
    <?php if (!empty($_SESSION['admin_id'])): ?>
    <div class="flex min-h-screen">
        <aside class="w-56 bg-neutral-900 text-white flex flex-col fixed inset-y-0 left-0">
            <div class="p-4 border-b border-neutral-800">
                <a href="<?= \App\Helpers::url('/admin') ?>" class="font-semibold text-white">Admin</a>
            </div>
            <nav class="flex-1 p-2 space-y-0.5">
                <a href="<?= \App\Helpers::url('/admin') ?>" class="block px-3 py-2 rounded-lg text-neutral-300 hover:bg-neutral-800 hover:text-white">Dashboard</a>
                <a href="<?= \App\Helpers::url('/admin/settings') ?>" class="block px-3 py-2 rounded-lg text-neutral-300 hover:bg-neutral-800 hover:text-white">Settings</a>
                <a href="<?= \App\Helpers::url('/admin/categories') ?>" class="block px-3 py-2 rounded-lg text-neutral-300 hover:bg-neutral-800 hover:text-white">Categories</a>
                <a href="<?= \App\Helpers::url('/admin/questions') ?>" class="block px-3 py-2 rounded-lg text-neutral-300 hover:bg-neutral-800 hover:text-white">Questions</a>
                <a href="<?= \App\Helpers::url('/admin/confessions') ?>" class="block px-3 py-2 rounded-lg text-neutral-300 hover:bg-neutral-800 hover:text-white">Confessions</a>
                <a href="<?= \App\Helpers::url('/admin/analytics') ?>" class="block px-3 py-2 rounded-lg text-neutral-300 hover:bg-neutral-800 hover:text-white">Analytics</a>
            </nav>
            <div class="p-2 border-t border-neutral-800">
                <form method="post" action="<?= \App\Helpers::url('/admin/logout') ?>"><?= \App\Helpers::csrfField() ?><button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-neutral-400 hover:bg-neutral-800 hover:text-white">Log out</button></form>
                <a href="<?= \App\Helpers::url('/') ?>" class="block px-3 py-2 rounded-lg text-neutral-400 hover:bg-neutral-800 hover:text-white text-sm">View site</a>
            </div>
        </aside>
        <main class="flex-1 ml-56 p-6">
            <?php if ($showFlash): ?>
            <div class="mb-4 p-4 rounded-xl <?= $flashIsError ? 'bg-red-50 text-red-800 border border-red-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' ?>">
                <?= \App\Helpers::e($flashMsg) ?>
            </div>
            <?php endif; ?>
            <?= $content ?? '' ?>
        </main>
    </div>
    <?php else: ?>
    <div class="min-h-screen flex items-center justify-center p-4">
        <?php if ($showFlash): ?>
        <div class="mb-4 p-4 rounded-xl <?= $flashIsError ? 'bg-red-50 text-red-800 border border-red-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' ?>">
            <?= \App\Helpers::e($flashMsg) ?>
        </div>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </div>
    <?php endif; ?>
</body>
</html>
