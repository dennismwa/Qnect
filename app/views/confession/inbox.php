<div class="max-w-xl mx-auto">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-white">Send an anonymous message</h1>
        <p class="mt-1 text-neutral-400">Your identity won’t be shared.</p>
    </div>

    <?php $success = \App\Helpers::flash('success'); if ($success): ?>
    <div class="mb-4 p-4 rounded-xl bg-emerald-900/30 border border-emerald-700 text-emerald-200 text-sm"><?= \App\Helpers::e($success) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= \App\Helpers::e(\App\Helpers::url("/confession/{$slug}")) ?>" enctype="multipart/form-data">
        <?= \App\Helpers::csrfField() ?>
        <div class="p-6 rounded-xl bg-neutral-900 border border-neutral-800 space-y-4">
            <div>
                <label class="block text-sm font-medium text-neutral-400 mb-2">Message</label>
                <textarea name="message" rows="4" required maxlength="2000" class="w-full px-4 py-2.5 rounded-lg bg-neutral-800 border border-neutral-700 text-white placeholder-neutral-500 resize-none" placeholder="Type your anonymous message..."></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-neutral-400 mb-2">Photo or video (optional, max 10MB)</label>
                <input type="file" name="media" accept="image/*,video/*" class="block w-full text-sm text-neutral-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-neutral-700 file:text-white hover:file:bg-neutral-600">
                <p class="mt-1 text-neutral-500 text-xs">On mobile this opens your gallery. Photos max 5MB, videos max 10MB.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-neutral-400 mb-2">Add an emoji (optional)</label>
                <input type="hidden" name="emoji" id="emoji_value" value="">
                <div class="flex flex-wrap gap-2 mt-2" id="emoji_picker" role="group" aria-label="Pick an emoji">
                    <?php $emojis = ['😊', '❤️', '🔥', '😂', '😢', '😍', '🤔', '👍', '😎', '🥺', '🙏', '💕', '✨', '😭', '🤫', '💯', '👀', '😘', '🥰', '😤']; foreach ($emojis as $e): ?>
                    <button type="button" class="w-10 h-10 rounded-lg border border-neutral-600 bg-neutral-800 text-xl hover:bg-neutral-700 hover:border-neutral-500 focus:border-white focus:outline-none focus:ring-2 focus:ring-neutral-500 tap-target emoji-btn" data-emoji="<?= \App\Helpers::e($e) ?>"><?= $e ?></button>
                    <?php endforeach; ?>
                </div>
                <p class="mt-2 text-neutral-500 text-xs">Click one to attach to your message.</p>
            </div>
        </div>
        <button type="submit" class="mt-4 tap-target w-full px-6 py-3.5 rounded-xl bg-white text-neutral-900 font-semibold hover:bg-neutral-200">
            Send anonymously
        </button>
    </form>

    <?php if (!empty($messages)): ?>
    <div class="mt-8">
        <h2 class="text-lg font-semibold text-white mb-3">Recent messages</h2>
        <div class="space-y-3">
            <?php foreach (array_slice($messages, 0, 10) as $m): ?>
            <div class="p-4 rounded-xl bg-neutral-900 border border-neutral-800">
                <p class="text-neutral-200"><?= \App\Helpers::e($m['message']) ?></p>
                <?php if (!empty($m['emoji'])): ?><span class="text-lg mt-1 inline-block"><?= \App\Helpers::e($m['emoji']) ?></span><?php endif; ?>
                <?php if (!empty($m['media_path'])): $mp = $m['media_path']; $isVideo = preg_match('/\.(mp4|webm|mov)$/i', $mp); ?>
                <div class="mt-2">
                    <?php if ($isVideo): ?>
                    <video src="<?= \App\Helpers::e(\App\Helpers::url($mp)) ?>" controls class="max-w-full rounded-lg max-h-64" preload="metadata"></video>
                    <?php else: ?>
                    <a href="<?= \App\Helpers::e(\App\Helpers::url($mp)) ?>" target="_blank" rel="noopener"><img src="<?= \App\Helpers::e(\App\Helpers::url($mp)) ?>" alt="Attachment" class="max-w-full rounded-lg max-h-64 object-cover"></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <script>
    document.querySelectorAll('.emoji-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var val = this.getAttribute('data-emoji');
            var input = document.getElementById('emoji_value');
            input.value = input.value === val ? '' : val;
            document.querySelectorAll('.emoji-btn').forEach(function(b) { b.classList.remove('ring-2', 'ring-white'); });
            if (input.value) this.classList.add('ring-2', 'ring-white');
        });
    });
    </script>
</div>
