<?php $a = $analytics ?? []; ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-neutral-900">Analytics</h1>
    <p class="text-neutral-500 text-sm">Usage and trends</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
        <p class="text-neutral-500 text-sm">Total games</p>
        <p class="text-2xl font-bold text-neutral-900 mt-1"><?= (int)($a['total_games'] ?? 0) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
        <p class="text-neutral-500 text-sm">Total responses</p>
        <p class="text-2xl font-bold text-neutral-900 mt-1"><?= (int)($a['total_responses'] ?? 0) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-5 shadow-sm">
        <p class="text-neutral-500 text-sm">Top category</p>
        <p class="text-lg font-semibold text-neutral-900 mt-1"><?= \App\Helpers::e($a['top_category_name'] ?? '—') ?></p>
    </div>
</div>
<div class="bg-white rounded-xl border border-neutral-200 p-6 shadow-sm">
    <h2 class="font-semibold text-neutral-900 mb-3">Daily (last 14 days)</h2>
    <?php if (!empty($a['daily'])): ?>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-neutral-200">
                    <th class="text-left py-2 font-medium text-neutral-700">Date</th>
                    <th class="text-right py-2 font-medium text-neutral-700">Games</th>
                    <th class="text-right py-2 font-medium text-neutral-700">Responses</th>
                    <th class="text-right py-2 font-medium text-neutral-700">Confessions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($a['daily'] as $d): ?>
                <tr class="border-b border-neutral-100">
                    <td class="py-2 text-neutral-600"><?= \App\Helpers::e($d['date']) ?></td>
                    <td class="py-2 text-right"><?= (int)($d['games_created'] ?? 0) ?></td>
                    <td class="py-2 text-right"><?= (int)($d['responses_submitted'] ?? 0) ?></td>
                    <td class="py-2 text-right"><?= (int)($d['confessions_sent'] ?? 0) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <p class="text-neutral-500">No daily data yet.</p>
    <?php endif; ?>
</div>
