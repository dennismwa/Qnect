<div class="mb-6">
    <a href="<?= \App\Helpers::url('/category/' . \App\Helpers::e($category['slug'])) ?>" class="text-neutral-400 hover:text-white text-sm font-medium">← <?= \App\Helpers::e($category['name']) ?></a>
    <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-white">Add a question</h1>
    <p class="mt-1 text-neutral-400">Your question will be saved to this category and can be used in games right away.</p>
</div>

<form method="post" action="<?= \App\Helpers::url('/category/' . \App\Helpers::e($category['slug']) . '/add-question') ?>" class="max-w-xl space-y-6">
    <?= \App\Helpers::csrfField() ?>
    <div class="p-6 rounded-xl bg-neutral-900 border border-neutral-800 space-y-4">
        <div>
            <label class="block text-sm font-medium text-neutral-300 mb-2">Question text <span class="text-neutral-500">(required)</span></label>
            <textarea name="question_text" required rows="3" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white placeholder-neutral-500 focus:ring-2 focus:ring-neutral-600 resize-none" placeholder="e.g. What is your love language?"><?= \App\Helpers::e(\App\Helpers::old('question_text')) ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-300 mb-2">Answer type</label>
            <select name="question_type" id="question_type" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white focus:ring-2 focus:ring-neutral-600">
                <option value="text">Text (free answer)</option>
                <option value="yes_no">Yes / No</option>
                <option value="multiple_choice">Multiple choice</option>
            </select>
        </div>
        <div id="options_wrap" class="hidden">
            <label class="block text-sm font-medium text-neutral-300 mb-2">Choices (one per line or comma-separated)</label>
            <textarea name="options" rows="4" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white placeholder-neutral-500 focus:ring-2 focus:ring-neutral-600 resize-none" placeholder="Option A&#10;Option B&#10;Option C"><?= \App\Helpers::e(\App\Helpers::old('options')) ?></textarea>
        </div>
    </div>
    <div class="flex flex-wrap gap-3">
        <button type="submit" class="tap-target px-6 py-3 rounded-xl bg-white text-neutral-900 font-semibold hover:bg-neutral-200">
            Save question
        </button>
        <a href="<?= \App\Helpers::url('/category/' . \App\Helpers::e($category['slug'])) ?>" class="tap-target px-6 py-3 rounded-xl border border-neutral-600 text-neutral-300 font-medium hover:bg-neutral-800">
            Cancel
        </a>
    </div>
</form>

<script>
document.getElementById('question_type').addEventListener('change', function() {
    document.getElementById('options_wrap').classList.toggle('hidden', this.value !== 'multiple_choice');
});
document.getElementById('question_type').dispatchEvent(new Event('change'));
</script>
