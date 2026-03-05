<div class="mb-6">
    <a href="<?= \App\Helpers::url('/categories') ?>" class="text-neutral-400 hover:text-white text-sm font-medium">← Categories</a>
    <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-white"><?= \App\Helpers::e($category['name']) ?></h1>
    <?php if (!empty($category['description'])): ?>
    <p class="mt-1 text-neutral-400"><?= \App\Helpers::e($category['description']) ?></p>
    <?php endif; ?>
    <p class="mt-2">
        <a href="<?= \App\Helpers::url('/category/' . \App\Helpers::e($category['slug']) . '/add-question') ?>" class="text-sm font-medium text-white hover:underline">+ Add a question to this category</a>
    </p>
</div>

<form method="post" action="<?= \App\Helpers::url('/create') ?>">
    <?= \App\Helpers::csrfField() ?>
    <p class="text-neutral-400 text-sm mb-4">Select one or more questions, set your options, then create your game link.</p>
    <div class="space-y-3 mb-8">
        <?php foreach ($questions ?? [] as $q): ?>
        <label class="flex items-start gap-3 p-4 rounded-xl border border-neutral-800 hover:border-neutral-700 cursor-pointer transition">
            <input type="checkbox" name="question_ids[]" value="<?= (int)$q['id'] ?>" class="mt-1 rounded border-neutral-600 text-white focus:ring-neutral-500">
            <span class="text-neutral-200"><?= \App\Helpers::e($q['question_text']) ?></span>
        </label>
        <?php endforeach; ?>
    </div>

    <div class="rounded-xl bg-neutral-900 border border-neutral-800 p-6 space-y-4">
        <h2 class="font-semibold text-white">Game options</h2>
        <div>
            <label class="block text-sm text-neutral-400 mb-1">Your name (optional)</label>
            <input type="text" name="creator_name" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white placeholder-neutral-500 focus:ring-2 focus:ring-neutral-600 focus:border-transparent" placeholder="For the receiver to see">
        </div>
        <label class="flex items-center gap-3">
            <input type="checkbox" name="allow_anonymous" value="1" checked class="rounded border-neutral-600 text-white focus:ring-neutral-500">
            <span class="text-neutral-300">Allow anonymous responses</span>
        </label>
        <label class="flex items-center gap-3">
            <input type="checkbox" name="require_name" value="1" class="rounded border-neutral-600 text-white focus:ring-neutral-500">
            <span class="text-neutral-300">Require receiver to enter their name</span>
        </label>
        <label class="flex items-center gap-3">
            <input type="checkbox" name="confession_mode" value="1" class="rounded border-neutral-600 text-white focus:ring-neutral-500">
            <span class="text-neutral-300">Confession mode (receiver can send a message too)</span>
        </label>
    </div>

    <?php if (!empty($questions)): ?>
    <div class="mt-6">
        <button type="submit" class="tap-target w-full sm:w-auto px-6 py-3.5 rounded-xl bg-white text-neutral-900 font-semibold hover:bg-neutral-200 transition">
            Create game & get link
        </button>
    </div>
    <?php else: ?>
    <p class="text-neutral-500 py-6">No questions in this category yet. <a href="<?= \App\Helpers::url('/category/' . \App\Helpers::e($category['slug']) . '/add-question') ?>" class="text-white font-medium hover:underline">Add the first question</a>.</p>
    <?php endif; ?>
</form>
