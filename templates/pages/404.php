<?php
$pageTitle = 'Page Not Found | ' . getSetting('site_name', "Gary's Tech Hub");
$pageDescription = 'The page you are looking for could not be found.';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';
?>

    <div class="pt-28 min-h-screen flex items-center justify-center">
        <div class="text-center px-4">
            <div class="text-8xl font-bold font-tech gradient-text mb-4">404</div>
            <h1 class="text-3xl font-bold mb-4">Page Not Found</h1>
            <p class="text-gray-400 mb-8 max-w-md mx-auto">The page you're looking for doesn't exist or has been moved.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="px-8 py-3 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all">
                    <i class="fas fa-home mr-2"></i>Go Home
                </a>
                <a href="/contact" class="px-8 py-3 glass-effect rounded-full text-white font-semibold hover:bg-white/10 transition-all border border-white/20">
                    <i class="fas fa-envelope mr-2"></i>Contact Us
                </a>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
