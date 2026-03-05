<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-white">Dashboard</h1>
    <p class="mt-1 text-neutral-400">Welcome back<?= $user && !empty($user['name']) ? ', ' . \App\Helpers::e($user['name']) : '' ?>.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2">
        <a href="<?= \App\Helpers::url('/create') ?>" class="block p-6 rounded-xl bg-neutral-900 border border-neutral-800 hover:border-neutral-700 transition tap-target">
            <span class="text-2xl">🎮</span>
            <h2 class="mt-2 font-semibold text-white">Create a game</h2>
            <p class="mt-1 text-neutral-400 text-sm">Pick questions and get a shareable link.</p>
        </a>
        <a href="<?= \App\Helpers::url('/confession') ?>" class="block p-6 rounded-xl bg-neutral-900 border border-neutral-800 hover:border-neutral-700 transition tap-target">
            <span class="text-2xl">🤫</span>
            <h2 class="mt-2 font-semibold text-white">Confession link</h2>
            <p class="mt-1 text-neutral-400 text-sm">Receive anonymous messages.</p>
        </a>
    </div>

    <?php if (!empty($myGames)): ?>
    <section class="mt-10">
        <h2 class="text-lg font-semibold text-white">Your games</h2>
        <p class="mt-1 text-neutral-400 text-sm">View responses and match results for games you created.</p>
        <ul class="mt-4 space-y-3">
            <?php foreach ($myGames as $g): ?>
            <li class="p-4 rounded-xl bg-neutral-900 border border-neutral-800 flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-neutral-400 text-sm"><?= \App\Helpers::e(date('M j, Y g:i A', strtotime($g['created_at']))) ?></span>
                    <?php if (!empty($g['creator_name'])): ?>
                    <span class="text-neutral-500 text-sm"> · <?= \App\Helpers::e($g['creator_name']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="flex gap-2">
                    <?php if (!empty($g['has_response'])): ?>
                    <a href="<?= \App\Helpers::url('/results/' . \App\Helpers::e($g['token'])) ?>" class="tap-target px-4 py-2 rounded-lg bg-white text-neutral-900 font-medium text-sm hover:bg-neutral-200">View responses</a>
                    <?php else: ?>
                    <a href="<?= \App\Helpers::url('/play/' . \App\Helpers::e($g['token'])) ?>" class="tap-target px-4 py-2 rounded-lg border border-neutral-600 text-neutral-300 font-medium text-sm hover:bg-neutral-800">Share link</a>
                    <?php endif; ?>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>

    <?php if (!empty($myConfessionLinks)): ?>
    <section class="mt-10">
        <h2 class="text-lg font-semibold text-white">Your confession links</h2>
        <p class="mt-1 text-neutral-400 text-sm">View anonymous messages sent to your links.</p>
        <ul class="mt-4 space-y-3">
            <?php foreach ($myConfessionLinks as $cl): ?>
            <li class="p-4 rounded-xl bg-neutral-900 border border-neutral-800 flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="font-medium text-white"><?= !empty($cl['title']) ? \App\Helpers::e($cl['title']) : 'Confession link' ?></span>
                    <span class="text-neutral-500 text-sm block mt-0.5"><?= (int)($cl['message_count'] ?? 0) ?> message(s)</span>
                </div>
                <a href="<?= \App\Helpers::url('/confession/' . \App\Helpers::e($cl['slug'])) ?>" class="tap-target px-4 py-2 rounded-lg bg-white text-neutral-900 font-medium text-sm hover:bg-neutral-200">View messages</a>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>

    <?php if (empty($myGames) && empty($myConfessionLinks)): ?>
    <p class="mt-8 text-neutral-500">Create a game or confession link above. Your games and confession inboxes will appear here.</p>
    <?php endif; ?>
</div>
