<?php
/**
 * Location + Service Combined Page (e.g., /phone-repairs-dublin)
 */
$serviceSlug = $_GET['service_slug'] ?? '';
$locationSlug = $_GET['location_slug'] ?? '';

$service = getServiceBySlug($serviceSlug);
$location = getLocationBySlug($locationSlug);

if (!$service || !$location) { http_response_code(404); require __DIR__ . '/404.php'; return; }

$subServices = getServices($service['id']);

$pageTitle = $service['title'] . ' ' . $location['name'] . ' | ' . getSetting('site_name');
$pageDescription = "Professional " . strtolower($service['title']) . " in " . $location['name'] . ". Fast, reliable service from Gary's Tech Hub. " . ($service['price'] ?: '');
$pageCanonical = SITE_URL . '/' . $service['slug'] . '-' . $location['slug'];

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';
$phone = $location['phone'] ?: getSetting('phone');
?>

    <div class="pt-24 pb-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-500 mb-6">
                <a href="/" class="hover:text-brand-cyan">Home</a> /
                <a href="/services/<?= e($service['slug']) ?>" class="hover:text-brand-cyan"><?= e($service['title']) ?></a> /
                <a href="/locations/<?= e($location['slug']) ?>" class="hover:text-brand-cyan"><?= e($location['name']) ?></a> /
                <span class="text-white"><?= e($service['title']) ?> <?= e($location['name']) ?></span>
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
            <h1 class="text-4xl md:text-5xl font-bold mb-4 font-tech"><?= e($service['title']) ?> in <span class="gradient-text"><?= e($location['name']) ?></span></h1>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                Professional <?= e(strtolower($service['title'])) ?> services in <?= e($location['name']) ?>, Ireland. <?= e($service['short_description']) ?>
            </p>
            <?php if ($service['price']): ?>
            <span class="inline-block mt-6 px-6 py-2 bg-brand-cyan/20 text-brand-cyan rounded-full text-lg font-semibold border border-brand-cyan/30">
                <?= e($service['price']) ?>
            </span>
            <?php endif; ?>
        </div>
    </section>

    <!-- Sub-services -->
    <?php if (!empty($subServices)): ?>
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-8 font-tech text-center"><?= e($service['title']) ?> Services in <span class="gradient-text"><?= e($location['name']) ?></span></h2>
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

    <!-- Local SEO Content -->
    <section class="py-16 bg-gradient-to-b from-transparent to-black/30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl p-8 border border-gray-800 text-gray-300 leading-relaxed">
                <h2 class="text-2xl font-bold mb-4 text-white">Why Choose Gary's Tech Hub for <?= e($service['title']) ?> in <?= e($location['name']) ?>?</h2>
                <ul class="space-y-3 mb-6">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-brand-cyan mt-1"></i> <span>Expert <?= e(strtolower($service['title'])) ?> technicians serving <?= e($location['name']) ?></span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-brand-cyan mt-1"></i> <span>Same-day service available for most repairs</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-brand-cyan mt-1"></i> <span>12-month warranty on all repairs</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-brand-cyan mt-1"></i> <span>Genuine parts and certified technicians</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-brand-cyan mt-1"></i> <span>No fix, no fee guarantee</span></li>
                </ul>
                <?php if ($location['seo_text']): ?>
                <p><?= nl2br(e($location['seo_text'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-2xl border border-brand-cyan/30 bg-gradient-to-br from-brand-blue/10 to-brand-cyan/5" style="padding: 10px;">
                <h2 class="text-3xl font-bold mb-4">Need <?= e($service['title']) ?> in <?= e($location['name']) ?>?</h2>
                <p class="text-gray-400 mb-8">Contact us today for a free quote.</p>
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

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
