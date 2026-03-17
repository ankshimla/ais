<?php
$meta = getPageMeta('pricing');
$pageTitle = $meta['seo_title'] ?? 'Pricing | ' . getSetting('site_name');
$pageDescription = $meta['seo_description'] ?? 'Transparent pricing for all our tech services.';
$pageCanonical = SITE_URL . '/pricing';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';

$parentServices = getServices();
?>

    <div class="pt-28">
        <section class="py-16 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/10 to-transparent"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 font-tech">Our <span class="gradient-text">Pricing</span></h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto mb-8">Transparent, competitive pricing with no hidden fees</p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <span class="px-4 py-2 glass-effect rounded-full text-sm font-semibold border border-green-500/30 text-green-400"><i class="fas fa-check-circle mr-1"></i>Free Diagnostics</span>
                    <span class="px-4 py-2 glass-effect rounded-full text-sm font-semibold border border-brand-cyan/30 text-brand-cyan"><i class="fas fa-shield-alt mr-1"></i>No Fix No Fee</span>
                    <span class="px-4 py-2 glass-effect rounded-full text-sm font-semibold border border-amber-500/30 text-amber-400"><i class="fas fa-medal mr-1"></i>12 Month Warranty</span>
                </div>
            </div>
        </section>
    </div>

    <!-- Pricing Tables -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8">
                <?php foreach ($parentServices as $svc):
                    $subServices = getServices($svc['id']);
                    if (empty($subServices)) continue;
                ?>
                <div class="glass-effect rounded-2xl border border-gray-800 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-brand-blue/20 to-brand-cyan/10 border-b border-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-xl flex items-center justify-center">
                                <i class="fas <?= e($svc['icon']) ?> text-xl text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold"><?= e($svc['title']) ?></h3>
                                <?php if ($svc['price']): ?>
                                <span class="text-brand-cyan text-sm"><?= e($svc['price']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <table class="w-full">
                            <tbody>
                                <?php foreach ($subServices as $sub): ?>
                                <tr class="border-b border-gray-800 last:border-0">
                                    <td class="py-3 text-gray-300">
                                        <i class="fas <?= e($sub['icon']) ?> text-brand-cyan mr-2 text-sm"></i>
                                        <?= e($sub['title']) ?>
                                    </td>
                                    <td class="py-3 text-right font-bold text-brand-cyan"><?= e($sub['price'] ?: 'Ask') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <a href="/services/<?= e($svc['slug']) ?>" class="block mt-4 text-center px-6 py-3 border border-brand-cyan/30 rounded-lg text-brand-cyan hover:bg-brand-cyan/10 transition-all text-sm font-semibold">
                            View Details →
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Emergency Express -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl p-8 border border-red-500/30 bg-gradient-to-br from-red-900/20 to-transparent text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-red-500 to-orange-500 rounded-2xl flex items-center justify-center animate-pulse">
                    <i class="fas fa-ambulance text-3xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold mb-2">Emergency Express Repair</h2>
                <p class="text-gray-400 mb-6 max-w-xl mx-auto">Need it fixed urgently? Our express service gets your device back in under 1 hour.</p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <span class="px-4 py-2 bg-red-500/20 text-red-400 rounded-full text-sm font-semibold border border-red-500/30"><i class="fas fa-clock mr-1"></i>1 Hour Service</span>
                    <span class="px-4 py-2 bg-red-500/20 text-red-400 rounded-full text-sm font-semibold border border-red-500/30"><i class="fas fa-bolt mr-1"></i>Priority Queue</span>
                </div>
                <a href="/contact" class="inline-block mt-6 px-8 py-3 bg-gradient-to-r from-red-500 to-orange-500 rounded-full text-white font-bold hover:shadow-lg transition-all">
                    Book Express Repair →
                </a>
            </div>
        </div>
    </section>

    <!-- Best Price Guarantee -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-effect rounded-2xl p-12 border border-amber-500/30 bg-gradient-to-br from-amber-900/10 to-transparent">
                <i class="fas fa-trophy text-5xl text-amber-400 mb-4"></i>
                <h2 class="text-3xl font-bold mb-4">Best Price Guarantee</h2>
                <p class="text-gray-400 mb-8 max-w-xl mx-auto">Found a cheaper price for the same repair? We'll match it and give you the same quality service with our 12-month warranty.</p>
                <a href="/contact" class="px-8 py-4 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all inline-block">
                    <i class="fas fa-calendar-check mr-2"></i>Get a Quote
                </a>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
