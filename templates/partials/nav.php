<?php
$logo = getSetting('logo', 'images/Garystechhub.jpg.png');
$parentServices = getServices();
$phone = getSetting('phone', '+353 87 645 8519');
?>
    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-effect transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center" style="min-height: 110px;">
                <a href="/" class="flex items-center group cursor-pointer flex-shrink-0">
                    <img src="<?= SITE_URL ?>/uploads/<?= e($logo) ?>" alt="<?= e(getSetting('site_name')) ?> Logo" style="height: 90px; width: auto; padding: 10px;" class="object-contain">
                </a>

                <!-- Desktop Mega Menu -->
                <div class="hidden lg:flex items-center space-x-6">
                    <!-- Services Mega Menu -->
                    <div class="relative group" id="megaMenuTrigger">
                        <button class="text-gray-300 hover:text-brand-cyan transition-colors text-sm font-medium uppercase tracking-wider flex items-center gap-1 py-2">
                            Services <i class="fas fa-chevron-down text-xs transition-transform group-hover:rotate-180"></i>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-0 pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="bg-brand-dark/98 backdrop-blur-xl border border-gray-700 rounded-2xl shadow-2xl shadow-black/50 p-6" style="min-width: 600px;">
                                <div class="grid grid-cols-2 gap-4">
                                    <?php foreach ($parentServices as $svc):
                                        $subServices = getServices($svc['id']);
                                    ?>
                                    <a href="/services/<?= e($svc['slug']) ?>" class="flex items-start gap-3 p-3 rounded-xl hover:bg-white/5 transition-colors group/item">
                                        <div class="w-10 h-10 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-lg flex items-center justify-center flex-shrink-0 group-hover/item:scale-110 transition-transform">
                                            <i class="fas <?= e($svc['icon'] ?: 'fa-cog') ?> text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-sm text-white group-hover/item:text-brand-cyan transition-colors"><?= e($svc['title']) ?></div>
                                            <?php if (!empty($subServices)): ?>
                                            <div class="text-xs text-gray-500 mt-0.5"><?= e(implode(', ', array_slice(array_column($subServices, 'title'), 0, 3))) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-800 flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-xs text-gray-500">
                                        <i class="fas fa-bolt text-yellow-400"></i>
                                        <span>Same-day emergency repairs available</span>
                                    </div>
                                    <a href="/contact" class="text-xs text-brand-cyan hover:underline">Get a Quote &rarr;</a>
                                </div>
                            </div>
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

                <button class="lg:hidden text-2xl text-brand-cyan" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden glass-effect border-t border-gray-800">
            <div class="px-4 pt-2 pb-6 space-y-1">
                <div class="text-xs text-gray-500 uppercase tracking-wider px-3 py-2 mt-2">Services</div>
                <?php foreach ($parentServices as $svc): ?>
                <a href="/services/<?= e($svc['slug']) ?>" class="flex items-center gap-2 px-3 py-2 text-gray-300 hover:text-brand-cyan rounded-lg hover:bg-white/5 transition-colors">
                    <i class="fas <?= e($svc['icon'] ?: 'fa-cog') ?> text-xs text-brand-cyan w-5"></i>
                    <span class="text-sm"><?= e($svc['title']) ?></span>
                </a>
                <?php endforeach; ?>
                <div class="border-t border-gray-800 my-2"></div>
                <a href="/about" class="block px-3 py-2 text-sm text-gray-300 hover:text-brand-cyan rounded-lg hover:bg-white/5 transition-colors">About</a>
                <a href="/blog" class="block px-3 py-2 text-sm text-gray-300 hover:text-brand-cyan rounded-lg hover:bg-white/5 transition-colors">Blog</a>
                <a href="/pricing" class="block px-3 py-2 text-sm text-gray-300 hover:text-brand-cyan rounded-lg hover:bg-white/5 transition-colors">Pricing</a>
                <a href="/faq" class="block px-3 py-2 text-sm text-gray-300 hover:text-brand-cyan rounded-lg hover:bg-white/5 transition-colors">FAQ</a>
                <a href="/fixhub" class="block px-3 py-2 text-sm text-gray-300 hover:text-brand-cyan rounded-lg hover:bg-white/5 transition-colors">FixHub Community</a>
                <div class="border-t border-gray-800 my-2"></div>
                <a href="/contact" class="block px-3 py-3 text-center bg-gradient-to-r from-brand-blue to-brand-cyan rounded-xl text-white font-semibold">Book Repair</a>
                <a href="tel:<?= e($phone) ?>" class="block px-3 py-3 text-center border border-brand-cyan/30 rounded-xl text-brand-cyan font-semibold mt-2">
                    <i class="fas fa-phone-alt mr-2"></i><?= e($phone) ?>
                </a>
            </div>
        </div>
    </nav>
