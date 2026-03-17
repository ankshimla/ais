<?php
/**
 * Homepage Template
 */
$meta = getPageMeta('home');
$pageTitle = $meta['seo_title'] ?? getSetting('header_text', "Gary's Tech Hub | Killiney Shopping Centre");
$pageDescription = $meta['seo_description'] ?? getSetting('hero_subheading');
$pageCanonical = SITE_URL . '/';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';

$parentServices = getServices();
$testimonials = db()->fetchAll("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order");
$logo = getSetting('logo', 'images/Garystechhub.jpg.png');
$phone = getSetting('phone', '+353 87 645 8519');
$heroHeading = getSetting('hero_heading', 'Your Local Tech Experts');
$heroSub = getSetting('hero_subheading', 'Professional repairs, phones, accessories & tech for sale.');
$heroBtn = getSetting('hero_button_text', 'Book a Repair');
$ctaHeading = getSetting('homepage_cta_heading', 'Ready to Get Started?');
$ctaText = getSetting('homepage_cta_text', 'Visit us in Killiney Shopping Centre or give us a call.');
?>

    <!-- Shop Banner -->
    <div style="margin-top: 200px;">
        <div class="w-full relative overflow-hidden py-10" style="background: linear-gradient(135deg, rgba(10,14,26,1) 0%, rgba(0,102,255,0.15) 30%, rgba(0,212,255,0.1) 50%, rgba(0,102,255,0.15) 70%, rgba(10,14,26,1) 100%);">
            <!-- Animated background elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute top-0 left-1/4 w-32 h-32 bg-brand-cyan/10 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute bottom-0 right-1/4 w-40 h-40 bg-brand-blue/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 0.5s;"></div>
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(0,212,255,0.05) 1px, transparent 0); background-size: 30px 30px;"></div>
            </div>
            <div class="relative max-w-5xl mx-auto px-4 flex flex-col md:flex-row items-center justify-center gap-6">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-2xl opacity-20 blur group-hover:opacity-40 transition-opacity"></div>
                    <img src="<?= SITE_URL ?>/uploads/<?= e($logo) ?>" alt="<?= e(getSetting('site_name')) ?> Logo" style="height: 90px; width: auto; padding: 10px;" class="relative object-contain rounded-xl">
                </div>
                <div class="hidden md:block h-12 w-px bg-gradient-to-b from-transparent via-brand-cyan/40 to-transparent"></div>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <span class="px-3 py-1.5 text-xs font-semibold rounded-full border border-brand-cyan/30 text-brand-cyan bg-brand-cyan/5">
                        <i class="fas fa-tools mr-1"></i>Repairs
                    </span>
                    <span class="px-3 py-1.5 text-xs font-semibold rounded-full border border-brand-blue/30 text-blue-400 bg-brand-blue/5">
                        <i class="fas fa-mobile-alt mr-1"></i>Phones
                    </span>
                    <span class="px-3 py-1.5 text-xs font-semibold rounded-full border border-purple-500/30 text-purple-400 bg-purple-500/5">
                        <i class="fas fa-headphones mr-1"></i>Accessories
                    </span>
                    <span class="px-3 py-1.5 text-xs font-semibold rounded-full border border-green-500/30 text-green-400 bg-green-500/5">
                        <i class="fas fa-wifi mr-1"></i>Broadband
                    </span>
                    <span class="px-3 py-1.5 text-xs font-semibold rounded-full border border-yellow-500/30 text-yellow-400 bg-yellow-500/5">
                        <i class="fas fa-robot mr-1"></i>AI
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden hero-gradient" style="margin-top: 20px;">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-brand-blue/20 rounded-full blur-3xl animate-pulse-slow"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-brand-cyan/10 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full h-full opacity-20">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(0,212,255,0.15) 1px, transparent 0); background-size: 40px 40px;"></div>
            </div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-block mb-4 px-4 py-1 rounded-full bg-brand-blue/20 border border-brand-cyan/30 text-brand-cyan text-sm font-semibold tracking-wider uppercase animate-float">
                <i class="fas fa-store mr-2"></i>Now Open in <?= e(getSetting('address', 'Killiney Shopping Centre')) ?>
            </div>

            <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                <span class="block text-white mb-2">Your Local</span>
                <span class="font-tech gradient-text scramble-text" id="scrambleText">TECH REPAIR</span>
                <span class="block text-white mt-2">Experts</span>
            </h1>

            <p class="text-xl md:text-2xl text-gray-400 mb-8 max-w-3xl mx-auto leading-relaxed">
                <?= e($heroSub) ?>
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
                <a href="/contact" class="px-8 py-4 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold text-lg hover:shadow-2xl hover:shadow-brand-cyan/50 transition-all transform hover:scale-105 flex items-center gap-2">
                    <i class="fas fa-wrench"></i>
                    Get a Quote
                </a>
                <a href="tel:<?= e($phone) ?>" class="px-8 py-4 glass-effect rounded-full text-white font-semibold hover:bg-white/10 transition-all flex items-center gap-2 border border-white/20">
                    <i class="fas fa-phone-alt text-brand-cyan"></i>
                    Call Now
                </a>
            </div>
            <!-- Storefront Image -->
            <div class="max-w-2xl mx-auto mt-12 mb-8">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl shadow-brand-cyan/20 border border-gray-700">
                    <img src="<?= SITE_URL ?>/uploads/images/storefront.png" alt="<?= e(getSetting('site_name')) ?> storefront" class="w-full h-auto">
                </div>
            </div>
            <!-- Service Icons -->
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4 max-w-5xl mx-auto mt-16">
                <?php
                $icons = [
                    ['fa-mobile-alt', 'Phones'], ['fa-headphones', 'Accessories'], ['fa-laptop', 'Computers'],
                    ['fa-tools', 'Repairs'], ['fa-wifi', 'Broadband'], ['fa-robot', 'AI']
                ];
                foreach ($icons as $i => $icon):
                ?>
                <div class="glass-effect p-4 rounded-xl hover:bg-white/10 transition-all cursor-pointer group <?= $i === 5 ? 'col-span-2 md:col-span-1' : '' ?>">
                    <i class="fas <?= $icon[0] ?> text-3xl text-brand-cyan mb-2 group-hover:scale-110 transition-transform"></i>
                    <p class="text-sm font-semibold"><?= $icon[1] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- Scroll Down Arrow -->
            <div class="flex justify-center mt-10 mb-6 animate-bounce">
                <i class="fas fa-chevron-down text-brand-cyan text-2xl"></i>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 font-tech">Our <span class="gradient-text">Services</span></h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">Comprehensive tech solutions for all your devices and connectivity needs</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($parentServices as $svc):
                    $subServices = getServices($svc['id']);
                ?>
                <div class="service-card glass-effect rounded-2xl p-8 border border-gray-800 hover:border-brand-cyan/50 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas <?= e($svc['icon']) ?> text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-white group-hover:text-brand-cyan transition-colors"><?= e($svc['title']) ?></h3>
                    <ul class="space-y-2 text-gray-400 mb-6">
                        <?php foreach ($subServices as $sub): ?>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-brand-green text-sm"></i> <?= e($sub['title']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-700">
                        <span class="text-brand-cyan font-bold"><?= e($svc['price'] ?: 'In-Store') ?></span>
                        <a href="/services/<?= e($svc['slug']) ?>" class="text-sm text-gray-400 hover:text-white transition-colors">Learn More →</a>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Emergency Repair -->
                <div class="service-card glass-effect rounded-2xl p-8 border border-red-500/30 hover:border-red-500/60 transition-all duration-300 group md:col-span-2 lg:col-span-2 bg-gradient-to-br from-red-900/20 to-transparent">
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-orange-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform animate-pulse">
                            <i class="fas fa-ambulance text-3xl text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold mb-2 text-white group-hover:text-red-400 transition-colors">Emergency Express Repair</h3>
                            <p class="text-gray-400 mb-4">Broken screen? Dead battery? We offer same-day emergency repairs while you shop. Most repairs completed within 1 hour.</p>
                            <div class="flex flex-wrap gap-4 items-center">
                                <span class="px-4 py-2 bg-red-500/20 text-red-400 rounded-full text-sm font-semibold border border-red-500/30">
                                    <i class="fas fa-clock mr-2"></i>1 Hour Service
                                </span>
                                <a href="/contact" class="text-red-400 hover:text-white transition-colors font-semibold">Book Express →</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Best Price -->
                <div class="service-card glass-effect rounded-2xl p-8 border border-amber-500/30 hover:border-amber-500/60 transition-all duration-300 group bg-gradient-to-br from-amber-900/20 to-transparent">
                    <div class="text-center">
                        <i class="fas fa-shield-alt text-4xl text-amber-400 mb-4 group-hover:scale-110 transition-transform"></i>
                        <h3 class="text-xl font-bold mb-2 text-white">Best Price Guarantee</h3>
                        <p class="text-gray-400 text-sm">Found a cheaper price? We'll match it. All repairs come with 12 months warranty.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <?php if (!empty($testimonials)): ?>
    <section class="py-24 bg-gradient-to-b from-transparent to-black/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 font-tech">What Our <span class="gradient-text">Customers</span> Say</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($testimonials as $t): ?>
                <div class="glass-effect rounded-2xl p-8 border border-gray-800">
                    <div class="flex gap-1 mb-4">
                        <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                        <i class="fas fa-star text-yellow-400"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-gray-300 mb-6 italic">"<?= e($t['text']) ?>"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-full flex items-center justify-center text-white font-bold">
                            <?= strtoupper(substr($t['name'], 0, 1)) ?>
                        </div>
                        <span class="font-semibold"><?= e($t['name']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA Section -->
    <section id="location" class="py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6 font-tech"><?= e($ctaHeading) ?></h2>
            <p class="text-gray-400 text-lg mb-8 max-w-2xl mx-auto"><?= e($ctaText) ?></p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="/contact" class="px-8 py-4 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold text-lg hover:shadow-2xl hover:shadow-brand-cyan/50 transition-all transform hover:scale-105 flex items-center gap-2">
                    <i class="fas fa-calendar-check"></i>
                    <?= e($heroBtn) ?>
                </a>
                <a href="tel:<?= e($phone) ?>" class="px-8 py-4 glass-effect rounded-full text-white font-semibold hover:bg-white/10 transition-all flex items-center gap-2 border border-white/20">
                    <i class="fas fa-phone-alt text-brand-cyan"></i>
                    <?= e($phone) ?>
                </a>
            </div>
            <?php if (getSetting('google_maps')): ?>
            <div class="mt-12 rounded-2xl overflow-hidden border border-gray-800">
                <?= getSetting('google_maps') ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Text Scramble Effect -->
    <script>
        class TextScramble {
            constructor(el) { this.el = el; this.chars = '!<>-_\\/[]{}—=+*^?#________'; this.update = this.update.bind(this); }
            setText(newText) {
                const oldText = this.el.innerText; const length = Math.max(oldText.length, newText.length);
                const promise = new Promise((resolve) => this.resolve = resolve); this.queue = [];
                for (let i = 0; i < length; i++) { const from = oldText[i] || ''; const to = newText[i] || ''; const start = Math.floor(Math.random() * 40); const end = start + Math.floor(Math.random() * 40); this.queue.push({ from, to, start, end }); }
                cancelAnimationFrame(this.frameRequest); this.frame = 0; this.update(); return promise;
            }
            update() {
                let output = ''; let complete = 0;
                for (let i = 0, n = this.queue.length; i < n; i++) { let { from, to, start, end, char } = this.queue[i]; if (this.frame >= end) { complete++; output += to; } else if (this.frame >= start) { if (!char || Math.random() < 0.28) { char = this.chars[Math.floor(Math.random() * this.chars.length)]; this.queue[i].char = char; } output += `<span class="text-brand-cyan">${char}</span>`; } else { output += from; } }
                this.el.innerHTML = output; if (complete === this.queue.length) { this.resolve(); } else { this.frameRequest = requestAnimationFrame(this.update); this.frame++; }
            }
        }
        const el = document.getElementById('scrambleText'); const fx = new TextScramble(el); let counter = 0;
        const phrases = ['TECH REPAIR', 'PHONE FIX', 'TECH SHOP', 'ACCESSORIES', 'COMPUTER HELP', 'WIFI EXPERTS', 'AI SOLUTIONS'];
        const next = () => { fx.setText(phrases[counter]).then(() => { setTimeout(next, 2000); }); counter = (counter + 1) % phrases.length; };
        setTimeout(next, 1000);

        // Intersection Observer for Animations
        const observer = new IntersectionObserver((entries) => { entries.forEach(entry => { if (entry.isIntersecting) { entry.target.style.opacity = '1'; entry.target.style.transform = 'translateY(0)'; } }); }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        document.querySelectorAll('.service-card').forEach((el, index) => { el.style.opacity = '0'; el.style.transform = 'translateY(20px)'; el.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`; observer.observe(el); });
    </script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
