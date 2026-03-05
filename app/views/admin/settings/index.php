<?php $s = $settings ?? []; ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-neutral-900">Settings</h1>
    <p class="text-neutral-500 text-sm">Site name, logo, SEO, and features</p>
</div>
<form method="post" action="<?= \App\Helpers::url('/admin/settings') ?>" enctype="multipart/form-data" class="space-y-6 max-w-2xl">
    <?= \App\Helpers::csrfField() ?>
    <div class="bg-white rounded-xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <h2 class="font-semibold text-neutral-900">General</h2>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Site name</label>
            <input type="text" name="site_name" value="<?= \App\Helpers::e($s['site_name'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Site description</label>
            <textarea name="site_description" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900"><?= \App\Helpers::e($s['site_description'] ?? '') ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Logo (upload)</label>
            <input type="file" name="logo" accept="image/*" class="w-full text-sm text-neutral-600">
            <?php if (!empty($s['logo_path'])): ?>
            <p class="mt-1 text-neutral-500 text-sm">Current: <?= \App\Helpers::e($s['logo_path']) ?></p>
            <label class="flex items-center gap-2 mt-2">
                <input type="checkbox" name="remove_logo" value="1" class="rounded border-neutral-300">
                <span class="text-neutral-700 text-sm">Remove logo</span>
            </label>
            <?php endif; ?>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Favicon (upload)</label>
            <input type="file" name="favicon" accept="image/x-icon,image/png" class="w-full text-sm text-neutral-600">
            <?php if (!empty($s['favicon_path'])): ?><p class="mt-1 text-neutral-500 text-sm">Current: <?= \App\Helpers::e($s['favicon_path']) ?></p><?php endif; ?>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <h2 class="font-semibold text-neutral-900">SEO</h2>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Meta title</label>
            <input type="text" name="meta_title" value="<?= \App\Helpers::e($s['meta_title'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Meta description</label>
            <textarea name="meta_description" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900"><?= \App\Helpers::e($s['meta_description'] ?? '') ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">OG image URL</label>
            <input type="url" name="og_image" value="<?= \App\Helpers::e($s['og_image'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
        </div>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <h2 class="font-semibold text-neutral-900">Features & limits</h2>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="pwa_enabled" value="1" <?= ($s['pwa_enabled'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded border-neutral-300">
            <span class="text-neutral-700">PWA enabled</span>
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="confession_enabled" value="1" <?= ($s['confession_enabled'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded border-neutral-300">
            <span class="text-neutral-700">Confession feature enabled</span>
        </label>
        <div class="flex gap-4">
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Min questions per game</label>
                <input type="number" name="min_questions_per_game" value="<?= \App\Helpers::e($s['min_questions_per_game'] ?? '5') ?>" min="1" max="20" class="w-24 px-3 py-2 rounded-lg border border-neutral-300 text-neutral-900">
            </div>
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Max questions per game</label>
                <input type="number" name="max_questions_per_game" value="<?= \App\Helpers::e($s['max_questions_per_game'] ?? '20') ?>" min="1" max="50" class="w-24 px-3 py-2 rounded-lg border border-neutral-300 text-neutral-900">
            </div>
        </div>
    </div>
    <button type="submit" class="px-6 py-2.5 rounded-xl bg-neutral-900 text-white font-medium hover:bg-neutral-800">Save settings</button>
</form>
