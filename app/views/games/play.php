<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Answer the questions</h1>
        <p class="mt-1 text-neutral-400">Your answers will be compared for a match score.</p>
    </div>
    <?php $gameUrl = \App\Helpers::flash('game_created'); if ($gameUrl): ?>
    <div class="mb-6 p-4 rounded-xl bg-neutral-800 border border-neutral-700">
        <p class="text-sm font-medium text-white">Game created! Share this link:</p>
        <div class="mt-2 flex flex-wrap gap-2">
            <input type="text" readonly value="<?= \App\Helpers::e($gameUrl) ?>" class="flex-1 min-w-0 px-3 py-2 rounded-lg bg-neutral-900 border border-neutral-700 text-white text-sm">
            <button type="button" onclick="navigator.clipboard.writeText('<?= \App\Helpers::e($gameUrl) ?>'); alert('Copied!')" class="tap-target px-4 py-2 rounded-lg bg-white text-neutral-900 font-medium text-sm">Copy</button>
        </div>
    </div>
    <?php endif; ?>

    <form method="post" action="<?= \App\Helpers::url("/play/{$token}") ?>">
        <?= \App\Helpers::csrfField() ?>
        <?php if (!empty($game['require_name']) || !empty($game['allow_anonymous'])): ?>
        <div class="mb-6 p-4 rounded-xl bg-neutral-900 border border-neutral-800">
            <label class="block text-sm font-medium text-neutral-300 mb-2">Your name <?= !empty($game['require_name']) ? '(required)' : '(optional)' ?></label>
            <input type="text" name="responder_name" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white" placeholder="Enter your name" <?= !empty($game['require_name']) ? 'required' : '' ?>>
        </div>
        <?php endif; ?>

        <div class="space-y-6">
            <?php foreach ($questions ?? [] as $i => $q): ?>
            <div class="p-5 rounded-xl bg-neutral-900 border border-neutral-800">
                <p class="font-medium text-white"><?= ($i + 1) ?>. <?= \App\Helpers::e($q['question_text']) ?></p>
                <div class="mt-3">
                    <?php
                    $name = 'answer_' . (int)$q['id'];
                    $type = $q['question_type'] ?? 'text';
                    $opts = $q['options'] ?? [];
                    ?>
                    <?php if ($type === 'yes_no'): ?>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="<?= $name ?>" value="Yes" required class="text-white focus:ring-neutral-500"> <span class="text-neutral-300">Yes</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="<?= $name ?>" value="No" class="text-white focus:ring-neutral-500"> <span class="text-neutral-300">No</span></label>
                    </div>
                    <?php elseif ($type === 'multiple_choice' && !empty($opts)): ?>
                    <div class="space-y-2">
                        <?php foreach ($opts as $opt): ?>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="<?= $name ?>" value="<?= \App\Helpers::e($opt) ?>" required class="text-white focus:ring-neutral-500">
                            <span class="text-neutral-300"><?= \App\Helpers::e($opt) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <?php elseif ($type === 'scale' && !empty($opts)): ?>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($opts as $opt): ?>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="<?= $name ?>" value="<?= \App\Helpers::e($opt) ?>" required class="sr-only peer">
                            <span class="px-3 py-1.5 rounded-lg border border-neutral-600 text-neutral-300 peer-checked:border-white peer-checked:bg-white peer-checked:text-neutral-900"><?= \App\Helpers::e($opt) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <?php elseif ($type === 'multiple' && !empty($opts)): ?>
                    <div class="space-y-2">
                        <?php foreach ($opts as $opt): ?>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="<?= $name ?>[]" value="<?= \App\Helpers::e($opt) ?>" class="rounded border-neutral-600 text-white focus:ring-neutral-500">
                            <span class="text-neutral-300"><?= \App\Helpers::e($opt) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <input type="text" name="<?= $name ?>" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white placeholder-neutral-500" placeholder="Your answer" required>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-8 sticky bottom-4 sm:static">
            <button type="submit" class="tap-target w-full sm:w-auto px-8 py-3.5 rounded-xl bg-white text-neutral-900 font-semibold hover:bg-neutral-200 transition shadow-lg">
                Submit answers
            </button>
        </div>
    </form>
</div>
