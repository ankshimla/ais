<?php
/**
 * Service Page Template
 */
$slug = $_GET['slug'] ?? '';
$service = getServiceBySlug($slug);
if (!$service) { http_response_code(404); require __DIR__ . '/404.php'; return; }

$subServices = getServices($service['id']);
$faqs = db()->fetchAll("SELECT * FROM service_faqs WHERE service_id = ? ORDER BY sort_order", [$service['id']]);
$relatedServices = db()->fetchAll("SELECT * FROM services WHERE parent_id IS NULL AND id != ? AND is_active = 1 ORDER BY sort_order LIMIT 3", [$service['id']]);

$pageTitle = $service['seo_title'] ?: $service['title'] . " | " . getSetting('site_name');
$pageDescription = $service['seo_description'] ?: $service['short_description'];
$pageCanonical = SITE_URL . '/services/' . $service['slug'];

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';
$phone = getSetting('phone');
?>

    <div class="pt-24 pb-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-500 mb-6">
                <a href="/" class="hover:text-brand-cyan">Home</a> /
                <a href="/#services" class="hover:text-brand-cyan">Services</a> /
                <span class="text-white"><?= e($service['title']) ?></span>
            </nav>
        </div>
    </div>

    <!-- Hero -->
    <section class="py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-2xl flex items-center justify-center">
                <i class="fas <?= e($service['icon']) ?> text-4xl text-white"></i>
            </div>
            <h1 class="text-4xl md:text-6xl font-bold mb-4 font-tech"><?= e($service['title']) ?></h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto mb-8"><?= e($service['short_description']) ?></p>
            <?php if ($service['price']): ?>
            <span class="inline-block px-6 py-2 bg-brand-cyan/20 text-brand-cyan rounded-full text-lg font-semibold border border-brand-cyan/30">
                <?= e($service['price']) ?>
            </span>
            <?php endif; ?>
        </div>
    </section>

    <!-- Sub-services -->
    <?php if (!empty($subServices)): ?>
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-8 font-tech text-center">Our <?= e($service['title']) ?> <span class="gradient-text">Services</span></h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($subServices as $sub): ?>
                <div class="glass-effect rounded-2xl p-6 border border-gray-800 hover:border-brand-cyan/50 transition-all group text-center">
                    <div class="w-14 h-14 mx-auto mb-4 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas <?= e($sub['icon']) ?> text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2 group-hover:text-brand-cyan transition-colors"><?= e($sub['title']) ?></h3>
                    <p class="text-gray-400 text-sm mb-3"><?= e($sub['short_description']) ?></p>
                    <?php if ($sub['price']): ?>
                    <span class="text-brand-cyan font-bold"><?= e($sub['price']) ?></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Description Content -->
    <?php if ($service['description']): ?>
    <section class="py-16 bg-gradient-to-b from-transparent to-black/30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl p-8 border border-gray-800">
                <div class="prose prose-invert max-w-none text-gray-300 leading-relaxed">
                    <?= $service['description'] ?>
                </div>
                <?php if ($service['content']): ?>
                <div class="mt-8 pt-8 border-t border-gray-700">
                    <?= $service['content'] ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQs -->
    <?php if (!empty($faqs)): ?>
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-8 font-tech text-center">Frequently Asked <span class="gradient-text">Questions</span></h2>
            <div class="space-y-4">
                <?php foreach ($faqs as $faq): ?>
                <div class="glass-effect rounded-xl border border-gray-800 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-white/5 transition-colors" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('i').classList.toggle('rotate-180');">
                        <span class="font-semibold"><?= e($faq['question']) ?></span>
                        <i class="fas fa-chevron-down text-brand-cyan transition-transform"></i>
                    </button>
                    <div class="hidden px-6 pb-4 text-gray-400"><?= e($faq['answer']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-2xl border border-brand-cyan/30 bg-gradient-to-br from-brand-blue/10 to-brand-cyan/5" style="padding: 10px;">
                <h2 class="text-3xl font-bold mb-4">Need <?= e($service['title']) ?>?</h2>
                <p class="text-gray-400 mb-8">Contact us today for a free quote. Same-day service available.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact" class="px-8 py-4 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all transform hover:scale-105">
                        <i class="fas fa-calendar-check mr-2"></i>Book Now
                    </a>
                    <a href="tel:<?= e($phone) ?>" class="px-8 py-4 glass-effect rounded-full text-white font-semibold hover:bg-white/10 transition-all border border-white/20">
                        <i class="fas fa-phone-alt text-brand-cyan mr-2"></i><?= e($phone) ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Services -->
    <?php if (!empty($relatedServices)): ?>
    <section class="py-16 bg-gradient-to-b from-transparent to-black/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8 text-center">Other Services</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <?php foreach ($relatedServices as $rel): ?>
                <a href="/services/<?= e($rel['slug']) ?>" class="glass-effect rounded-2xl p-6 border border-gray-800 hover:border-brand-cyan/50 transition-all group text-center">
                    <i class="fas <?= e($rel['icon']) ?> text-3xl text-brand-cyan mb-3 group-hover:scale-110 transition-transform"></i>
                    <h3 class="font-bold group-hover:text-brand-cyan transition-colors"><?= e($rel['title']) ?></h3>
                    <p class="text-gray-400 text-sm mt-1"><?= e($rel['short_description']) ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
