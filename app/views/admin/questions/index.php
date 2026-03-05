<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="text-2xl font-bold text-neutral-900">Questions</h1>
        <p class="text-neutral-500 text-sm">Manage question bank</p>
    </div>
    <div class="flex gap-2 items-center">
        <form method="get" class="flex gap-2">
            <select name="category_id" onchange="this.form.submit()" class="px-3 py-2 rounded-lg border border-neutral-300 text-neutral-900 text-sm">
                <option value="">All categories</option>
                <?php foreach ($categories ?? [] as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= (isset($currentCategoryId) && (int)$cat['id'] === (int)$currentCategoryId) ? 'selected' : '' ?>><?= \App\Helpers::e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <a href="<?= \App\Helpers::url('/admin/questions/new') ?>" class="px-4 py-2 rounded-xl bg-neutral-900 text-white font-medium hover:bg-neutral-800 text-sm">Add question</a>
    </div>
</div>
<div class="bg-white rounded-xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-neutral-50 border-b border-neutral-200">
            <tr>
                <th class="px-4 py-3 font-medium text-neutral-700">Question</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Category</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Type</th>
                <th class="px-4 py-3 font-medium text-neutral-700"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($questions ?? [] as $q): ?>
            <tr class="border-b border-neutral-100 hover:bg-neutral-50">
                <td class="px-4 py-3 text-neutral-900 max-w-md truncate"><?= \App\Helpers::e($q['question_text']) ?></td>
                <td class="px-4 py-3 text-neutral-500 text-sm"><?= \App\Helpers::e($q['category_name'] ?? '') ?></td>
                <td class="px-4 py-3 text-neutral-500 text-sm"><?= \App\Helpers::e($q['question_type'] ?? 'text') ?></td>
                <td class="px-4 py-3">
                    <a href="<?= \App\Helpers::url('/admin/questions/' . (int)$q['id']) ?>" class="text-neutral-600 hover:text-neutral-900 font-medium text-sm">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if (isset($totalPages) && $totalPages > 1): ?>
<div class="mt-4 flex gap-2">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a href="?page=<?= $i ?><?= isset($currentCategoryId) ? '&category_id=' . $currentCategoryId : '' ?>" class="px-3 py-1.5 rounded-lg border border-neutral-300 text-neutral-700 text-sm hover:bg-neutral-100 <?= $i === $page ? 'bg-neutral-900 text-white border-neutral-900' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>
