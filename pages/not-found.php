<?php includes("header"); ?>

<div class="min-h-[70vh] flex items-center justify-center px-6">
    <div class="max-w-lg text-center">

        <div class="mb-6">
            <h1 class="text-8xl font-bold text-slate-300">404</h1>
            <h2 class="text-3xl font-semibold text-slate-800 mt-2">
                Page Not Found
            </h2>
        </div>

        <p class="text-slate-500 text-lg mb-8">
            Sorry, the page you're looking for doesn't exist, has been moved,
            or is temporarily unavailable.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a
                href="<?= url('/') ?>"
                class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                Go Home
            </a>
        </div>

    </div>
</div>

<?php includes("footer"); ?>