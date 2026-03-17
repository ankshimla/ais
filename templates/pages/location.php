<?php
/**
 * Location Hub Page Template
 */
$slug = $_GET['slug'] ?? '';
$location = getLocationBySlug($slug);
if (!$location) { http_response_code(404); require __DIR__ . '/404.php'; return; }

$availableServices = db()->fetchAll(
    "SELECT s.* FROM services s
     INNER JOIN location_services ls ON s.id = ls.service_id
     WHERE ls.location_id = ? AND ls.is_available = 1 AND s.parent_id IS NULL AND s.is_active = 1
     ORDER BY s.sort_order", [$location['id']]
);

$pageTitle = $location['seo_title'] ?: 'Tech Services in ' . $location['name'] . ' | ' . getSetting('site_name');
$pageDescription = $location['seo_description'] ?: 'Professional tech repair services in ' . $location['name'] . '. Phone repairs, computer repairs, broadband setup and more.';
$pageCanonical = SITE_URL . '/locations/' . $location['slug'];

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';
$phone = $location['phone'] ?: getSetting('phone');
$email = $location['email'] ?: getSetting('email');
?>

    <div class="pt-24 pb-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-500 mb-6">
                <a href="/" class="hover:text-brand-cyan">Home</a> /
                <a href="/#services" class="hover:text-brand-cyan">Locations</a> /
                <span class="text-white"><?= e($location['name']) ?></span>
            </nav>
        </div>
    </div>

    <!-- Hero -->
    <section class="py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-2xl flex items-center justify-center">
                <i class="fas fa-map-marker-alt text-4xl text-white"></i>
            </div>
            <h1 class="text-4xl md:text-6xl font-bold mb-4 font-tech">Tech Services in <span class="gradient-text"><?= e($location['name']) ?></span></h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto"><?= e($location['intro_text'] ?: "Gary's Tech Hub serves " . $location['name'] . " with expert tech repair services.") ?></p>
        </div>
    </section>

    <!-- Available Services -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-8 font-tech text-center">Services Available in <span class="gradient-text"><?= e($location['name']) ?></span></h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($availableServices as $svc): ?>
                <a href="/<?= e($svc['slug']) ?>-<?= e($location['slug']) ?>" class="glass-effect rounded-2xl p-6 border border-gray-800 hover:border-brand-cyan/50 transition-all group">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas <?= e($svc['icon']) ?> text-xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold group-hover:text-brand-cyan transition-colors"><?= e($svc['title']) ?> in <?= e($location['name']) ?></h3>
                    </div>
                    <p class="text-gray-400 text-sm"><?= e($svc['short_description']) ?></p>
                    <?php if ($svc['price']): ?>
                    <span class="inline-block mt-3 text-brand-cyan font-bold"><?= e($svc['price']) ?></span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SEO Text -->
    <?php if ($location['seo_text']): ?>
    <section class="py-16 bg-gradient-to-b from-transparent to-black/30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl p-8 border border-gray-800 text-gray-300 leading-relaxed">
                <?= nl2br(e($location['seo_text'])) ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Map & Contact -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-2xl border border-brand-cyan/30 bg-gradient-to-br from-brand-blue/10 to-brand-cyan/5" style="padding: 10px;">
                <h2 class="text-3xl font-bold mb-4">Contact Us for <?= e($location['name']) ?> Services</h2>
                <p class="text-gray-400 mb-6"><?= e($phone) ?> &bull; <?= e($email) ?></p>
                <?php if ($location['address']): ?>
                <p class="text-gray-400 mb-6"><?= e($location['address']) ?></p>
                <?php endif; ?>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact" class="px-8 py-4 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all transform hover:scale-105">
                        <i class="fas fa-calendar-check mr-2"></i>Book Now
                    </a>
                    <a href="tel:<?= e($phone) ?>" class="px-8 py-4 glass-effect rounded-full text-white font-semibold hover:bg-white/10 transition-all border border-white/20">
                        <i class="fas fa-phone-alt text-brand-cyan mr-2"></i>Call Now
                    </a>
                </div>
            </div>
            <?php if ($location['map_embed']): ?>
            <div class="mt-8 rounded-2xl overflow-hidden border border-gray-800">
                <?= $location['map_embed'] ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
