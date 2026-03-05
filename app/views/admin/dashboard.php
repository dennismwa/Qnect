<?php $a = $analytics ?? []; ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-neutral-900">Dashboard</h1>
    <p class="text-neutral-500 text-sm">Overview of your site</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
        <p class="text-neutral-500 text-sm">Total games created</p>
        <p class="text-2xl font-bold text-neutral-900 mt-1"><?= (int)($a['total_games'] ?? 0) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
        <p class="text-neutral-500 text-sm">Total responses</p>
        <p class="text-2xl font-bold text-neutral-900 mt-1"><?= (int)($a['total_responses'] ?? 0) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
        <p class="text-neutral-500 text-sm">Total confessions</p>
        <p class="text-2xl font-bold text-neutral-900 mt-1"><?= (int)($a['total_confessions'] ?? 0) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
        <p class="text-neutral-500 text-sm">Most popular category</p>
        <p class="text-lg font-semibold text-neutral-900 mt-1"><?= \App\Helpers::e($a['top_category_name'] ?? '—') ?></p>
    </div>
</div>
<div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
    <h2 class="font-semibold text-neutral-900 mb-3">Last 30 days</h2>
    <p class="text-neutral-500">Games: <?= (int)($a['last_30_games'] ?? 0) ?> · Responses: <?= (int)($a['last_30_responses'] ?? 0) ?> · Confessions: <?= (int)($a['last_30_confessions'] ?? 0) ?></p>
</div>
