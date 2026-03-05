<section class="text-center py-12 sm:py-16 lg:py-20">
    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight max-w-3xl mx-auto">
        The question game that brings you closer
    </h1>
    <p class="mt-4 sm:mt-6 text-neutral-400 text-lg sm:text-xl max-w-2xl mx-auto">
        <?= \App\Helpers::e($metaDescription ?? $siteName) ?>
    </p>
    <div class="mt-8 sm:mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="<?= \App\Helpers::url('/create') ?>" class="w-full sm:w-auto tap-target inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-white text-neutral-900 font-semibold hover:bg-neutral-200 transition shadow-lg">
            Create a game
        </a>
        <a href="<?= \App\Helpers::url('/categories') ?>" class="w-full sm:w-auto tap-target inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-neutral-600 text-neutral-200 font-medium hover:bg-neutral-800 transition">
            Browse categories
        </a>
    </div>
</section>

<section class="mt-12 sm:mt-16">
    <h2 class="text-xl font-semibold text-white mb-4">Categories</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach (array_slice($categories ?? [], 0, 6) as $cat): ?>
        <a href="<?= \App\Helpers::url('/category/' . \App\Helpers::e($cat['slug'])) ?>" class="block p-5 rounded-xl bg-neutral-900 border border-neutral-800 hover:border-neutral-700 hover:bg-neutral-800/80 transition tap-target">
            <span class="text-neutral-500 text-sm"><?= (int)($cat['question_count'] ?? 0) ?> questions</span>
            <h3 class="mt-1 font-medium text-white"><?= \App\Helpers::e($cat['name']) ?></h3>
            <?php if (!empty($cat['description'])): ?>
            <p class="mt-2 text-neutral-400 text-sm line-clamp-2"><?= \App\Helpers::e($cat['description']) ?></p>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
    <div class="mt-6 text-center">
        <a href="<?= \App\Helpers::url('/categories') ?>" class="text-neutral-400 hover:text-white font-medium">View all categories →</a>
    </div>
</section>

<section class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-8 rounded-2xl bg-neutral-900/50 border border-neutral-800 p-6 sm:p-8">
    <div>
        <h2 class="text-lg font-semibold text-white">Match score</h2>
        <p class="mt-2 text-neutral-400">Create a game, answer the questions, then share the link. When they answer, see how well you match.</p>
    </div>
    <div>
        <h2 class="text-lg font-semibold text-white">Anonymous confessions</h2>
        <p class="mt-2 text-neutral-400">Generate a link and receive anonymous messages—like NGL. Optional emoji reactions.</p>
    </div>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "<?= \App\Helpers::e($siteName ?? 'Qnect') ?>",
  "description": "<?= \App\Helpers::e($metaDescription ?? 'Relationship question game and match score') ?>",
  "applicationCategory": "Game"
}
</script>
