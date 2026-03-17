<?php
$meta = getPageMeta('about');
$pageTitle = $meta['seo_title'] ?? 'About Us | ' . getSetting('site_name');
$pageDescription = $meta['seo_description'] ?? 'Meet the team behind Gary\'s Tech Hub.';
$pageCanonical = SITE_URL . '/about';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';
$logo = getSetting('logo', 'images/Garystechhub.jpg.png');
$testimonials = db()->fetchAll("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order LIMIT 3");
?>

    <!-- Shop Banner -->
    <div class="pt-20">
        <div class="w-full bg-gradient-to-r from-brand-dark via-brand-blue/30 to-brand-dark py-8">
            <div class="max-w-5xl mx-auto px-4 flex items-center justify-center gap-6">
                <img src="<?= SITE_URL ?>/uploads/<?= e($logo) ?>" alt="Logo" class="h-16 w-16 rounded-xl object-cover">
                <div class="text-center">
                    <h2 class="text-3xl md:text-4xl font-bold font-tech tracking-wider">Gary's <span class="text-brand-cyan">Tech</span> Hub</h2>
                    <p class="text-gray-400 text-sm tracking-widest uppercase mt-1">Repairs &bull; Phones &bull; Accessories &bull; Computers &bull; Broadband &bull; AI</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 font-tech">About <span class="gradient-text">Us</span></h1>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">We're a team of passionate tech experts dedicated to providing fast, reliable, and affordable tech services in <?= e(getSetting('address', 'Killiney Shopping Centre')) ?>.</p>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold mb-6 font-tech">Our <span class="gradient-text">Story</span></h2>
                    <p class="text-gray-400 mb-4 leading-relaxed">Gary's Tech Hub started with a simple mission — to bring expert tech repair and support services to the local community. What began as a passion for fixing devices has grown into a comprehensive tech hub offering everything from phone repairs to AI solutions.</p>
                    <p class="text-gray-400 leading-relaxed">Located in <?= e(getSetting('address', 'Killiney Shopping Centre')) ?>, we pride ourselves on honest pricing, quality workmanship, and building lasting relationships with our customers.</p>
                </div>
                <div class="rounded-2xl overflow-hidden border border-gray-700 shadow-2xl shadow-brand-cyan/10">
                    <img src="<?= SITE_URL ?>/uploads/images/storefront.png" alt="Gary's Tech Hub Storefront" class="w-full h-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="py-16 bg-gradient-to-b from-transparent to-black/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php
                $stats = [
                    ['500+', 'Devices Fixed', 'fa-tools'],
                    ['98%', 'Satisfaction Rate', 'fa-heart'],
                    ['1hr', 'Average Repair', 'fa-clock'],
                    ['12mo', 'Warranty', 'fa-shield-alt']
                ];
                foreach ($stats as $stat):
                ?>
                <div class="glass-effect rounded-2xl p-6 text-center border border-gray-800">
                    <i class="fas <?= $stat[2] ?> text-3xl text-brand-cyan mb-3"></i>
                    <div class="text-3xl font-bold text-white mb-1"><?= $stat[0] ?></div>
                    <div class="text-gray-400 text-sm"><?= $stat[1] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-12 font-tech text-center">Our <span class="gradient-text">Values</span></h2>
            <div class="grid md:grid-cols-3 gap-8">
                <?php
                $values = [
                    ['Honesty', 'Transparent pricing with no hidden fees. We\'ll always give you an honest assessment.', 'fa-handshake'],
                    ['Quality', 'We use genuine parts and follow industry best practices for every repair.', 'fa-gem'],
                    ['Community', 'We\'re proud to serve our local community and build lasting relationships.', 'fa-users']
                ];
                foreach ($values as $val):
                ?>
                <div class="glass-effect rounded-2xl p-8 border border-gray-800 text-center hover:border-brand-cyan/50 transition-all">
                    <div class="w-16 h-16 mx-auto mb-6 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-2xl flex items-center justify-center">
                        <i class="fas <?= $val[2] ?> text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3"><?= $val[0] ?></h3>
                    <p class="text-gray-400"><?= $val[1] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="py-16 bg-gradient-to-b from-transparent to-black/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-12 font-tech text-center">Meet the <span class="gradient-text">Team</span></h2>
            <div class="grid md:grid-cols-3 gap-8">
                <?php
                $team = [
                    ['Gary', 'Founder & Lead Tech', 'With over 10 years in tech repair, Gary leads the team with expertise and passion.'],
                    ['Sarah', 'Customer Relations', 'Sarah ensures every customer gets the best experience and support.'],
                    ['Mark', 'Senior Technician', 'Mark specialises in computer repairs and network solutions.']
                ];
                foreach ($team as $member):
                ?>
                <div class="glass-effect rounded-2xl p-8 border border-gray-800 text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-full flex items-center justify-center text-2xl font-bold text-white">
                        <?= strtoupper(substr($member[0], 0, 1)) ?>
                    </div>
                    <h3 class="text-xl font-bold mb-1"><?= $member[0] ?></h3>
                    <p class="text-brand-cyan text-sm mb-3"><?= $member[1] ?></p>
                    <p class="text-gray-400 text-sm"><?= $member[2] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <?php if (!empty($testimonials)): ?>
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-12 font-tech text-center">What Our <span class="gradient-text">Customers</span> Say</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($testimonials as $t): ?>
                <div class="glass-effect rounded-2xl p-8 border border-gray-800">
                    <div class="flex gap-1 mb-4">
                        <?php for ($i = 0; $i < $t['rating']; $i++): ?><i class="fas fa-star text-yellow-400"></i><?php endfor; ?>
                    </div>
                    <p class="text-gray-300 mb-6 italic">"<?= e($t['text']) ?>"</p>
                    <span class="font-semibold"><?= e($t['name']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
