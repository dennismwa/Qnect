<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-neutral-900">Categories</h1>
        <p class="text-neutral-500 text-sm">Manage question categories</p>
    </div>
    <a href="<?= \App\Helpers::url('/admin/categories/new') ?>" class="px-4 py-2 rounded-xl bg-neutral-900 text-white font-medium hover:bg-neutral-800">Add category</a>
</div>
<div class="bg-white rounded-xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-neutral-50 border-b border-neutral-200">
            <tr>
                <th class="px-4 py-3 font-medium text-neutral-700">Name</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Slug</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Questions</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Active</th>
                <th class="px-4 py-3 font-medium text-neutral-700"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories ?? [] as $c): ?>
            <tr class="border-b border-neutral-100 hover:bg-neutral-50">
                <td class="px-4 py-3 text-neutral-900"><?= \App\Helpers::e($c['name']) ?></td>
                <td class="px-4 py-3 text-neutral-500 text-sm"><?= \App\Helpers::e($c['slug']) ?></td>
                <td class="px-4 py-3 text-neutral-500"><?= (int)($c['question_count'] ?? 0) ?></td>
                <td class="px-4 py-3"><?= !empty($c['is_active']) ? 'Yes' : 'No' ?></td>
                <td class="px-4 py-3">
                    <a href="<?= \App\Helpers::url('/admin/categories/' . (int)$c['id']) ?>" class="text-neutral-600 hover:text-neutral-900 font-medium text-sm">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
