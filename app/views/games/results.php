<?php
$creatorAnswers = $creatorAnswers ?? [];
$receiverAnswers = $receiverAnswers ?? [];
$byQuestion = [];
foreach ($questions ?? [] as $q) {
    $id = (int)$q['id'];
    $byQuestion[$id] = [
        'question' => $q,
        'creator' => $creatorAnswers[$id] ?? null,
        'receiver' => $receiverAnswers[$id] ?? null,
    ];
}
$playUrl = \App\Helpers::absoluteUrl("/play/{$token}");
?>
<div class="max-w-2xl mx-auto">
    <?php if ($matchResult): ?>
    <div class="text-center mb-8 p-8 rounded-2xl bg-neutral-900 border border-neutral-800">
        <p class="text-5xl sm:text-6xl font-bold text-white"><?= (int)$matchResult['percent'] ?>%</p>
        <p class="mt-2 text-xl font-semibold text-neutral-200"><?= \App\Helpers::e($matchResult['message']) ?></p>
        <div class="mt-4 h-2 rounded-full bg-neutral-800 overflow-hidden max-w-xs mx-auto">
            <div class="h-full rounded-full bg-white transition-all duration-500" style="width: <?= (int)$matchResult['percent'] ?>%"></div>
        </div>
        <p class="mt-2 text-neutral-500 text-sm"><?= (int)$matchResult['matched'] ?> of <?= (int)$matchResult['total'] ?> answers matched</p>
    </div>
    <?php else: ?>
    <div class="text-center mb-8 p-8 rounded-2xl bg-neutral-900 border border-neutral-800">
        <p class="text-xl font-semibold text-white">Responses submitted</p>
        <p class="mt-1 text-neutral-400">View answers below. No match score (creator didn’t answer first).</p>
    </div>
    <?php endif; ?>

    <div class="space-y-4 mb-8">
        <?php foreach ($byQuestion as $row): ?>
        <div class="p-5 rounded-xl bg-neutral-900 border border-neutral-800">
            <p class="font-medium text-white"><?= \App\Helpers::e($row['question']['question_text']) ?></p>
            <div class="mt-3 flex flex-col sm:flex-row gap-4 text-sm">
                <?php if ($row['creator'] !== null): ?>
                <span class="text-neutral-500">Creator: <span class="text-neutral-300"><?= \App\Helpers::e($row['creator']) ?></span></span>
                <?php endif; ?>
                <span class="text-neutral-500">Receiver: <span class="text-neutral-300"><?= \App\Helpers::e($row['receiver'] ?? '—') ?></span></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="flex flex-wrap gap-3">
        <a href="<?= \App\Helpers::url('/') ?>" class="tap-target px-5 py-2.5 rounded-xl bg-white text-neutral-900 font-medium hover:bg-neutral-200">Create your own game</a>
        <button type="button" onclick="navigator.share ? navigator.share({ title: document.title, url: '<?= \App\Helpers::e($playUrl) ?>' }) : navigator.clipboard.writeText('<?= \App\Helpers::e($playUrl) ?>'); alert('Link copied!')" class="tap-target px-5 py-2.5 rounded-xl border border-neutral-600 text-neutral-200 font-medium hover:bg-neutral-800">Share link</button>
        <a href="https://wa.me/?text=<?= rawurlencode('Check out our match score! ' . $playUrl) ?>" target="_blank" rel="noopener" class="tap-target px-5 py-2.5 rounded-xl border border-neutral-600 text-neutral-200 font-medium hover:bg-neutral-800">WhatsApp</a>
        <a href="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= rawurlencode($playUrl) ?>" target="_blank" rel="noopener" class="tap-target px-5 py-2.5 rounded-xl border border-neutral-600 text-neutral-200 font-medium hover:bg-neutral-800">Get QR code</a>
    </div>
</div>
