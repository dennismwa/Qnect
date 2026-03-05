<form method="post" action="<?= \App\Helpers::url('/admin/login') ?>" class="w-full max-w-sm bg-white rounded-2xl shadow-xl border border-neutral-200 p-6">
    <?= \App\Helpers::csrfField() ?>
    <h1 class="text-xl font-bold text-neutral-900">Admin login</h1>
    <p class="mt-1 text-neutral-500 text-sm">Sign in to the dashboard</p>
    <div class="mt-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Email</label>
            <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900 focus:ring-2 focus:ring-neutral-400">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Password</label>
            <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-lg border border-neutral-300 text-neutral-900 focus:ring-2 focus:ring-neutral-400">
        </div>
        <button type="submit" class="w-full py-2.5 rounded-xl bg-neutral-900 text-white font-medium hover:bg-neutral-800">Sign in</button>
    </div>
</form>
