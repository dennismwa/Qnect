<div class="max-w-xl mx-auto text-center">
    <h1 class="text-2xl sm:text-3xl font-bold text-white">Anonymous confession link</h1>
    <p class="mt-2 text-neutral-400">Generate a link. Share it. Receive anonymous messages—like NGL.</p>

    <?php $successMsg = \App\Helpers::flash('success'); if ($successMsg): ?>
    <div class="mt-4 p-4 rounded-xl bg-emerald-900/30 border border-emerald-700 text-emerald-200 text-sm">
        <?= \App\Helpers::e($successMsg) ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($linkUrl)): ?>
    <div class="mt-8 p-6 rounded-2xl bg-neutral-900 border border-neutral-800">
        <p class="text-sm text-neutral-500 mb-2">Your link (share with anyone):</p>
        <div class="flex flex-col sm:flex-row gap-2">
            <input type="text" readonly value="<?= \App\Helpers::e($linkUrl) ?>" class="flex-1 px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white text-sm">
            <button type="button" onclick="navigator.clipboard.writeText('<?= \App\Helpers::e($linkUrl) ?>'); (window.showToast && showToast('Copied!', 'success')) || alert('Copied!')" class="tap-target px-4 py-2.5 rounded-lg bg-white text-neutral-900 font-medium hover:bg-neutral-200">Copy</button>
        </div>
        <div class="mt-4 flex flex-wrap justify-center gap-2">
            <a href="https://wa.me/?text=<?= rawurlencode('Send me anonymous messages: ' . $linkUrl) ?>" target="_blank" rel="noopener" class="tap-target inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-neutral-600 text-neutral-200 hover:bg-neutral-800">WhatsApp</a>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener" class="tap-target inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-neutral-600 text-neutral-200 hover:bg-neutral-800">Instagram</a>
        </div>
    </div>
    <p class="mt-6 text-neutral-500 text-sm">Generate another link below.</p>
    <?php endif; ?>

    <form method="post" action="<?= \App\Helpers::url('/confession') ?>" class="mt-6 text-left">
        <?= \App\Helpers::csrfField() ?>
        <div class="p-6 rounded-xl bg-neutral-900 border border-neutral-800">
            <label class="block text-sm font-medium text-neutral-400 mb-2">Link title (optional)</label>
            <input type="text" name="title" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white" placeholder="e.g. Send me confessions">
        </div>
        <button type="submit" class="mt-4 tap-target w-full sm:w-auto px-6 py-3 rounded-xl bg-white text-neutral-900 font-semibold hover:bg-neutral-200">
            Generate confession link
        </button>
    </form>
</div>
