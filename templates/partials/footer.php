<?php
$logo = getSetting('logo', 'images/Garystechhub.jpg.png');
$phone = getSetting('phone', '+353 87 645 8519');
$whatsapp = getSetting('whatsapp', '353876458519');
$footerText = getSetting('footer_text', '© 2026 Gary\'s Tech Hub. All rights reserved.');
$address = getSetting('address', 'Killiney Shopping Centre, Killiney, Co. Dublin');
$parentServices = getServices();

$socialLinks = [
    ['key' => 'facebook', 'icon' => 'fa-facebook-f', 'hover' => 'hover:bg-blue-600'],
    ['key' => 'instagram', 'icon' => 'fa-instagram', 'hover' => 'hover:bg-pink-600'],
    ['key' => 'tiktok', 'icon' => 'fa-tiktok', 'hover' => 'hover:bg-gray-700'],
    ['key' => 'youtube', 'icon' => 'fa-youtube', 'hover' => 'hover:bg-red-600'],
    ['key' => 'linkedin', 'icon' => 'fa-linkedin-in', 'hover' => 'hover:bg-blue-700'],
    ['key' => 'twitter', 'icon' => 'fa-x-twitter', 'hover' => 'hover:bg-sky-500'],
];
?>
    <!-- Footer -->
    <footer class="bg-black border-t border-gray-900 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="<?= SITE_URL ?>/uploads/<?= e($logo) ?>" alt="<?= e(getSetting('site_name')) ?> Logo" class="h-10 w-10 rounded object-cover flex-shrink-0">
                        <span class="text-2xl font-bold font-tech">Gary's Tech Hub</span>
                    </div>
                    <p class="text-gray-500 mb-4 max-w-sm">Repairs, phones, accessories & tech for sale in <?= e(getSetting('address', 'Killiney Shopping Centre')) ?>. Fast, reliable, and guaranteed service.</p>
                    <p class="text-sm text-gray-600"><?= e($footerText) ?></p>
                    <div class="flex gap-3 mt-4">
                        <?php foreach ($socialLinks as $social):
                            $url = getSetting($social['key']);
                            if (empty($url)) continue;
                        ?>
                        <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center <?= $social['hover'] ?> transition-colors text-sm" aria-label="<?= ucfirst($social['key']) ?>"><i class="fab <?= $social['icon'] ?>"></i></a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold mb-4 text-white">Services</h4>
                    <ul class="space-y-2 text-gray-500">
                        <?php foreach ($parentServices as $svc): ?>
                        <li><a href="/services/<?= e($svc['slug']) ?>" class="hover:text-brand-cyan transition-colors"><?= e($svc['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-white">Company</h4>
                    <ul class="space-y-2 text-gray-500">
                        <li><a href="/about" class="hover:text-brand-cyan transition-colors">About Us</a></li>
                        <li><a href="/blog" class="hover:text-brand-cyan transition-colors">Blog</a></li>
                        <li><a href="/faq" class="hover:text-brand-cyan transition-colors">FAQ</a></li>
                        <li><a href="/#location" class="hover:text-brand-cyan transition-colors">Location</a></li>
                        <li><a href="/contact" class="hover:text-brand-cyan transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-900 text-center text-gray-600 text-sm">
                <p><?= e($address) ?></p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/<?= e($whatsapp) ?>?text=Hi%20Gary's%20Tech%20Hub!%20I'd%20like%20to%20enquire%20about%20a%20repair." target="_blank" class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 hover:scale-110 transition-all group" aria-label="Chat on WhatsApp">
        <i class="fab fa-whatsapp text-white text-3xl"></i>
        <span class="absolute right-16 bg-white text-gray-800 px-3 py-1 rounded-lg text-sm font-semibold shadow-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Chat with us!</span>
    </a>

    <!-- Navbar scroll effect -->
    <script>
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
                navbar.style.background = 'rgba(10, 14, 26, 0.95)';
            } else {
                navbar.classList.remove('shadow-lg');
                navbar.style.background = 'rgba(255, 255, 255, 0.05)';
            }
        });

        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    document.getElementById('mobileMenu').classList.add('hidden');
                }
            });
        });
    </script>

    <!-- AI Chatbot -->
    <script src="<?= SITE_URL ?>/assets/js/chatbot.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/structured-data.js"></script>
</body>
</html>
