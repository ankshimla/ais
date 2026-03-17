<?php
$logo = getSetting('logo', 'images/Garystechhub.jpg.png');
$logoHeight = getSetting('logo_height', '50');
$parentServices = getServices();
?>
    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-effect transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="/" class="flex items-center space-x-3 group cursor-pointer">
                    <img src="<?= SITE_URL ?>/uploads/<?= e($logo) ?>" alt="<?= e(getSetting('site_name')) ?> Logo" class="h-12 w-12 rounded-lg object-cover flex-shrink-0">
                    <div>
                        <h1 class="text-2xl font-bold font-tech tracking-wider">Gary's <span class="text-brand-cyan">Tech</span> Hub</h1>
                        <p class="text-xs text-gray-400 tracking-widest uppercase"><?= e(getSetting('address', 'Killiney Shopping Centre')) ?></p>
                    </div>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <div class="relative group">
                        <a href="/#services" class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider">Services</a>
                        <div class="absolute top-full left-0 mt-2 w-56 bg-brand-dark/95 border border-gray-800 rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <?php foreach ($parentServices as $svc): ?>
                            <a href="/services/<?= e($svc['slug']) ?>" class="block px-4 py-2 text-sm text-gray-300 hover:text-brand-cyan hover:bg-white/5 transition-colors"><?= e($svc['title']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="/about" class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider">About</a>
                    <a href="/blog" class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider">Blog</a>
                    <a href="/pricing" class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider">Pricing</a>
                    <a href="/faq" class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider">FAQ</a>
                    <a href="/#location" class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider">Location</a>
                    <a href="/fixhub" class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider">FixHub</a>
                    <a href="/contact" class="px-6 py-2 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-semibold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all transform hover:scale-105">
                        <?= e(getSetting('hero_button_text', 'Book Repair')) ?>
                    </a>
                </div>
                <button class="md:hidden text-2xl text-brand-cyan" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden glass-effect border-t border-gray-800">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <?php foreach ($parentServices as $svc): ?>
                <a href="/services/<?= e($svc['slug']) ?>" class="block px-3 py-2 text-gray-300 hover:text-brand-cyan"><?= e($svc['title']) ?></a>
                <?php endforeach; ?>
                <a href="/about" class="block px-3 py-2 text-gray-300 hover:text-brand-cyan">About</a>
                <a href="/blog" class="block px-3 py-2 text-gray-300 hover:text-brand-cyan">Blog</a>
                <a href="/pricing" class="block px-3 py-2 text-gray-300 hover:text-brand-cyan">Pricing</a>
                <a href="/faq" class="block px-3 py-2 text-gray-300 hover:text-brand-cyan">FAQ</a>
                <a href="/fixhub" class="block text-gray-300 hover:text-brand-cyan transition-colors py-2">FixHub Community</a>
                <a href="/contact" class="block px-3 py-2 text-brand-cyan font-semibold">Book Repair</a>
            </div>
        </div>
    </nav>
