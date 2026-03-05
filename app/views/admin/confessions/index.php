<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-neutral-900">Confessions</h1>
        <p class="text-neutral-500 text-sm">Moderate anonymous messages</p>
        <?php if (!empty($unapprovedCount)): ?><p class="text-amber-600 text-sm mt-1"><?= (int)$unapprovedCount ?> awaiting approval</p><?php endif; ?>
    </div>
</div>
<div class="bg-white rounded-xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-neutral-50 border-b border-neutral-200">
            <tr>
                <th class="px-4 py-3 font-medium text-neutral-700">Message</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Link</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Date</th>
                <th class="px-4 py-3 font-medium text-neutral-700">Approved</th>
                <th class="px-4 py-3 font-medium text-neutral-700"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($confessions ?? [] as $c): ?>
            <tr class="border-b border-neutral-100 hover:bg-neutral-50">
                <td class="px-4 py-3 text-neutral-900 max-w-md"><?= \App\Helpers::e(mb_substr($c['message'], 0, 100)) ?><?= mb_strlen($c['message']) > 100 ? '…' : '' ?></td>
                <td class="px-4 py-3 text-neutral-500 text-sm"><?= \App\Helpers::e($c['link_slug'] ?? '') ?></td>
                <td class="px-4 py-3 text-neutral-500 text-sm"><?= \App\Helpers::e($c['created_at'] ?? '') ?></td>
                <td class="px-4 py-3"><?= !empty($c['is_approved']) ? 'Yes' : 'No' ?></td>
                <td class="px-4 py-3 flex gap-2">
                    <?php if (empty($c['is_approved'])): ?>
                    <form method="post" action="<?= \App\Helpers::url('/admin/confessions/' . (int)$c['id'] . '/approve') ?>"><?= \App\Helpers::csrfField() ?><button type="submit" class="text-emerald-600 hover:text-emerald-800 text-sm font-medium">Approve</button></form>
                    <?php endif; ?>
                    <form method="post" action="<?= \App\Helpers::url('/admin/confessions/' . (int)$c['id'] . '/delete') ?>" onsubmit="return confirm('Delete this confession?');"><?= \App\Helpers::csrfField() ?><button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button></form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
