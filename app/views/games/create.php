<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-white">Create a game</h1>
    <p class="mt-1 text-neutral-400">Pick a category below, choose questions (as many as you like), and get a unique link to share.</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($categories ?? [] as $cat): ?>
    <a href="<?= \App\Helpers::url('/category/' . \App\Helpers::e($cat['slug'])) ?>" class="block p-5 rounded-xl bg-neutral-900 border border-neutral-800 hover:border-neutral-700 hover:bg-neutral-800/80 transition tap-target">
        <span class="text-neutral-500 text-sm"><?= (int)($cat['question_count'] ?? 0) ?> questions</span>
        <h2 class="mt-1 font-medium text-white"><?= \App\Helpers::e($cat['name']) ?></h2>
        <?php if (!empty($cat['description'])): ?>
        <p class="mt-2 text-neutral-400 text-sm line-clamp-2"><?= \App\Helpers::e($cat['description']) ?></p>
        <?php endif; ?>
        <span class="mt-3 inline-block text-sm text-white font-medium">Choose questions →</span>
    </a>
    <?php endforeach; ?>
</div>
