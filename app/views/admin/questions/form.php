<?php $q = $question; $isEdit = $q !== null; ?>
<div class="mb-6">
    <a href="<?= \App\Helpers::url('/admin/questions') ?>" class="text-neutral-500 hover:text-neutral-700 text-sm">← Questions</a>
    <h1 class="mt-2 text-2xl font-bold text-neutral-900"><?= $isEdit ? 'Edit question' : 'New question' ?></h1>
</div>
<form method="post" action="<?= $isEdit ? \App\Helpers::url('/admin/questions/' . (int)$q['id']) : \App\Helpers::url('/admin/questions') ?>" class="max-w-2xl space-y-4">
    <?= \App\Helpers::csrfField() ?>
    <div class="bg-white rounded-xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Category</label>
            <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
                <?php foreach ($categories ?? [] as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= ($isEdit && (int)$q['category_id'] === (int)$cat['id']) ? 'selected' : '' ?>><?= \App\Helpers::e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Question text</label>
            <textarea name="question_text" required rows="3" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900"><?= $isEdit ? \App\Helpers::e($q['question_text']) : '' ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Type</label>
            <select name="question_type" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
                <option value="text" <?= $isEdit && ($q['question_type'] ?? '') === 'text' ? 'selected' : '' ?>>Text</option>
                <option value="yes_no" <?= $isEdit && ($q['question_type'] ?? '') === 'yes_no' ? 'selected' : '' ?>>Yes / No</option>
                <option value="multiple_choice" <?= $isEdit && ($q['question_type'] ?? '') === 'multiple_choice' ? 'selected' : '' ?>>Multiple choice</option>
                <option value="multiple" <?= $isEdit && ($q['question_type'] ?? '') === 'multiple' ? 'selected' : '' ?>>Select multiple</option>
                <option value="scale" <?= $isEdit && ($q['question_type'] ?? '') === 'scale' ? 'selected' : '' ?>>Scale</option>
                <option value="emoji" <?= $isEdit && ($q['question_type'] ?? '') === 'emoji' ? 'selected' : '' ?>>Emoji</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Options (JSON array for multiple_choice/scale/multiple)</label>
            <input type="text" name="options" value="<?= $isEdit && !empty($q['options']) ? \App\Helpers::e(is_array($q['options']) ? json_encode($q['options']) : $q['options']) : '' ?>" placeholder='["Option A", "Option B"]' class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900 font-mono text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Difficulty</label>
            <select name="difficulty" class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900">
                <option value="">—</option>
                <option value="easy" <?= $isEdit && ($q['difficulty'] ?? '') === 'easy' ? 'selected' : '' ?>>Easy</option>
                <option value="medium" <?= $isEdit && ($q['difficulty'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                <option value="hard" <?= $isEdit && ($q['difficulty'] ?? '') === 'hard' ? 'selected' : '' ?>>Hard</option>
            </select>
        </div>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_public" value="1" <?= ($isEdit && !empty($q['is_public'])) || !$isEdit ? 'checked' : '' ?> class="rounded border-neutral-300">
            <span class="text-neutral-700">Public</span>
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_approved" value="1" <?= ($isEdit && !empty($q['is_approved'])) || !$isEdit ? 'checked' : '' ?> class="rounded border-neutral-300">
            <span class="text-neutral-700">Approved</span>
        </label>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-neutral-900 text-white font-medium hover:bg-neutral-800"><?= $isEdit ? 'Update' : 'Create' ?></button>
        <?php if ($isEdit): ?>
        <form method="post" action="<?= \App\Helpers::url('/admin/questions/' . (int)$q['id'] . '/delete') ?>" onsubmit="return confirm('Delete this question?');"><?= \App\Helpers::csrfField() ?><button type="submit" class="px-6 py-2.5 rounded-xl border border-red-300 text-red-700 font-medium hover:bg-red-50">Delete</button></form>
        <?php endif; ?>
    </div>
</form>
