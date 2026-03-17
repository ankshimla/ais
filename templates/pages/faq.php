<?php
$meta = getPageMeta('faq');
$pageTitle = $meta['seo_title'] ?? 'FAQ | ' . getSetting('site_name');
$pageDescription = $meta['seo_description'] ?? 'Frequently asked questions about our services.';
$pageCanonical = SITE_URL . '/faq';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';

$allFaqs = getFAQsByCategory();
$categories = [];
foreach ($allFaqs as $faq) {
    $categories[$faq['category']][] = $faq;
}

$categoryLabels = [
    'general' => 'General Questions',
    'repairs' => 'Repairs',
    'pricing' => 'Pricing & Payment',
    'broadband' => 'Broadband & AI'
];
?>

    <div class="pt-28">
        <section class="py-16 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/10 to-transparent"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 font-tech">Frequently Asked <span class="gradient-text">Questions</span></h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">Find answers to common questions about our services</p>
            </div>
        </section>
    </div>

    <section class="py-16 pb-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php foreach ($categories as $cat => $faqs): ?>
            <div class="mb-12">
                <h2 class="text-2xl font-bold mb-6 font-tech">
                    <span class="gradient-text"><?= e($categoryLabels[$cat] ?? ucfirst($cat)) ?></span>
                </h2>
                <div class="space-y-4">
                    <?php foreach ($faqs as $faq): ?>
                    <div class="glass-effect rounded-xl border border-gray-800 overflow-hidden">
                        <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-white/5 transition-colors" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('i').classList.toggle('rotate-180');">
                            <span class="font-semibold pr-4"><?= e($faq['question']) ?></span>
                            <i class="fas fa-chevron-down text-brand-cyan transition-transform flex-shrink-0"></i>
                        </button>
                        <div class="hidden px-6 pb-4 text-gray-400 leading-relaxed"><?= e($faq['answer']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- CTA -->
            <div class="glass-effect rounded-2xl p-8 border border-brand-cyan/30 bg-gradient-to-br from-brand-blue/10 to-brand-cyan/5 text-center mt-12">
                <h2 class="text-2xl font-bold mb-2">Still Have Questions?</h2>
                <p class="text-gray-400 mb-6">Contact us directly and we'll be happy to help.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact" class="px-8 py-3 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all">
                        <i class="fas fa-envelope mr-2"></i>Contact Us
                    </a>
                    <a href="tel:<?= e(getSetting('phone')) ?>" class="px-8 py-3 glass-effect rounded-full text-white font-semibold hover:bg-white/10 transition-all border border-white/20">
                        <i class="fas fa-phone-alt text-brand-cyan mr-2"></i><?= e(getSetting('phone')) ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
