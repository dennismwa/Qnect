<?php $c = $category; $isEdit = $c !== null; ?>
<div class="mb-6">
    <a href="<?= \App\Helpers::url('/admin/categories') ?>" class="text-neutral-500 hover:text-neutral-700 text-sm">← Categories</a>
    <h1 class="mt-2 text-2xl font-bold text-neutral-900"><?= $isEdit ? 'Edit category' : 'New category' ?></h1>
</div>
<form method="post" action="<?= $isEdit ? \App\Helpers::url('/admin/categories/' . (int)$c['id']) : \App\Helpers::url('/admin/categories') ?>" class="max-w-xl space-y-4">
    <?= \App\Helpers::csrfField() ?>
    <div class="bg-white rounded-xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Name</label>
            <input type="text" name="name" required value="<?= $isEdit ? \App\Helpers::e($c['name']) : '' ?>" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Slug (URL)</label>
            <input type="text" name="slug" value="<?= $isEdit ? \App\Helpers::e($c['slug']) : '' ?>" placeholder="e.g. couples" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900"><?= $isEdit ? \App\Helpers::e($c['description'] ?? '') : '' ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Icon (name)</label>
            <input type="text" name="icon" value="<?= $isEdit ? \App\Helpers::e($c['icon'] ?? '') : '' ?>" placeholder="e.g. heart" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Sort order</label>
            <input type="number" name="sort_order" value="<?= $isEdit ? (int)($c['sort_order'] ?? 0) : 0 ?>" class="w-24 px-3 py-2 rounded-lg border border-neutral-300 text-neutral-900">
        </div>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" <?= ($isEdit && !empty($c['is_active'])) || !$isEdit ? 'checked' : '' ?> class="rounded border-neutral-300">
            <span class="text-neutral-700">Active</span>
        </label>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-neutral-900 text-white font-medium hover:bg-neutral-800"><?= $isEdit ? 'Update' : 'Create' ?></button>
        <?php if ($isEdit): ?>
        <form method="post" action="<?= \App\Helpers::url('/admin/categories/' . (int)$c['id'] . '/delete') ?>" onsubmit="return confirm('Delete this category?');"><?= \App\Helpers::csrfField() ?><button type="submit" class="px-6 py-2.5 rounded-xl border border-red-300 text-red-700 font-medium hover:bg-red-50">Delete</button></form>
        <?php endif; ?>
    </div>
</form>
