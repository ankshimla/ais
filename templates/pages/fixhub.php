<?php
$pageTitle = 'FixHub Community | ' . getSetting('site_name');
$pageDescription = 'Join the FixHub community for tech support and problem solving.';
$pageCanonical = SITE_URL . '/fixhub';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';
?>

    <div class="pt-20">
        <section class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-8">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 font-tech">Fix<span class="gradient-text">Hub</span> Community</h1>
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">Tech support community powered by Gary's Tech Hub</p>
                </div>
                <div id="fixhub-app"></div>
            </div>
        </section>
    </div>

    <script src="<?= SITE_URL ?>/assets/js/fixhub.js"></script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
