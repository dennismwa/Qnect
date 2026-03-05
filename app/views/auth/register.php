<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold text-white text-center">Create account</h1>
    <p class="mt-1 text-neutral-400 text-center text-sm">Save your games and create custom questions</p>
    <form method="post" action="<?= \App\Helpers::url('/register') ?>" class="mt-8 space-y-4">
        <?= \App\Helpers::csrfField() ?>
        <div>
            <label class="block text-sm font-medium text-neutral-400 mb-1">Name (optional)</label>
            <input type="text" name="name" value="<?= \App\Helpers::e(\App\Helpers::old('name')) ?>" class="w-full px-4 py-2.5 rounded-lg bg-neutral-900 border border-neutral-700 text-white placeholder-neutral-500 focus:ring-2 focus:ring-neutral-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-400 mb-1">Email</label>
            <input type="email" name="email" required value="<?= \App\Helpers::e(\App\Helpers::old('email')) ?>" class="w-full px-4 py-2.5 rounded-lg bg-neutral-900 border border-neutral-700 text-white placeholder-neutral-500 focus:ring-2 focus:ring-neutral-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-400 mb-1">Password (min 8 characters)</label>
            <input type="password" name="password" required minlength="8" class="w-full px-4 py-2.5 rounded-lg bg-neutral-900 border border-neutral-700 text-white placeholder-neutral-500 focus:ring-2 focus:ring-neutral-600">
        </div>
        <button type="submit" class="tap-target w-full py-3 rounded-xl bg-white text-neutral-900 font-semibold hover:bg-neutral-200">Sign up</button>
    </form>
    <p class="mt-4 text-center text-neutral-500 text-sm">Already have an account? <a href="<?= \App\Helpers::url('/login') ?>" class="text-white hover:underline">Log in</a></p>
</div>
