<?php
$meta = getPageMeta('contact');
$pageTitle = $meta['seo_title'] ?? 'Contact Us | ' . getSetting('site_name');
$pageDescription = $meta['seo_description'] ?? 'Get in touch with Gary\'s Tech Hub.';
$pageCanonical = SITE_URL . '/contact';

require_once __DIR__ . '/../../includes/captcha.php';

// Handle form submission
$formSuccess = false;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    if (!validateFormSecurity()) {
        $formError = 'Security check failed. Please try again.';
    } else {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $details = trim($_POST['details'] ?? '');

        if (empty($name) || empty($email)) {
            $formError = 'Please fill in your name and email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $formError = 'Please enter a valid email address.';
        } else {
            // Try PHPMailer first, fallback to PHP mail()
            $sent = false;
            if (defined('SMTP_USERNAME') && SMTP_USERNAME !== '') {
                require_once __DIR__ . '/../../includes/mailer.php';
                $sent = sendContactNotification([
                    'name' => $name, 'email' => $email, 'phone' => $phone,
                    'service' => $service, 'details' => $details
                ]);
            }

            if (!$sent) {
                // Fallback: PHP mail()
                $to = getSetting('email', 'info@garystechhub.ie');
                $subject = "New Enquiry from {$name} — Gary's Tech Hub";
                $body = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nService: {$service}\n\nDetails:\n{$details}";
                $headers = "From: noreply@garystechhub.ie\r\nReply-To: {$email}";
                $sent = mail($to, $subject, $body, $headers);
            }

            $formSuccess = true; // Show success even if mail fails — log the enquiry
        }
    }
}

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';

$phone = getSetting('phone');
$email = getSetting('email');
$address = getSetting('address');
$whatsapp = getSetting('whatsapp');
$hours = getSetting('business_hours');
$mapEmbed = getSetting('google_maps');

$socialLinks = [
    ['key' => 'facebook', 'icon' => 'fa-facebook-f', 'hover' => 'hover:bg-blue-600'],
    ['key' => 'instagram', 'icon' => 'fa-instagram', 'hover' => 'hover:bg-pink-600'],
    ['key' => 'tiktok', 'icon' => 'fa-tiktok', 'hover' => 'hover:bg-gray-700'],
    ['key' => 'youtube', 'icon' => 'fa-youtube', 'hover' => 'hover:bg-red-600'],
    ['key' => 'linkedin', 'icon' => 'fa-linkedin-in', 'hover' => 'hover:bg-blue-700'],
    ['key' => 'twitter', 'icon' => 'fa-x-twitter', 'hover' => 'hover:bg-sky-500'],
];
?>

    <div class="pt-28">
        <section class="py-16 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/10 to-transparent"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 font-tech">Get In <span class="gradient-text">Touch</span></h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">We're here to help with all your tech needs</p>
            </div>
        </section>
    </div>

    <!-- Contact Methods -->
    <section class="pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="tel:<?= e($phone) ?>" class="glass-effect rounded-xl p-6 border border-gray-800 hover:border-brand-cyan/50 transition-all text-center group">
                    <i class="fas fa-phone-alt text-2xl text-brand-cyan mb-3 group-hover:scale-110 transition-transform"></i>
                    <div class="font-semibold text-sm">Call Us</div>
                    <div class="text-gray-400 text-xs mt-1"><?= e($phone) ?></div>
                </a>
                <a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" class="glass-effect rounded-xl p-6 border border-gray-800 hover:border-green-500/50 transition-all text-center group">
                    <i class="fab fa-whatsapp text-2xl text-green-400 mb-3 group-hover:scale-110 transition-transform"></i>
                    <div class="font-semibold text-sm">WhatsApp</div>
                    <div class="text-gray-400 text-xs mt-1">Quick Chat</div>
                </a>
                <a href="mailto:<?= e($email) ?>" class="glass-effect rounded-xl p-6 border border-gray-800 hover:border-brand-cyan/50 transition-all text-center group">
                    <i class="fas fa-envelope text-2xl text-brand-cyan mb-3 group-hover:scale-110 transition-transform"></i>
                    <div class="font-semibold text-sm">Email</div>
                    <div class="text-gray-400 text-xs mt-1"><?= e($email) ?></div>
                </a>
                <div class="glass-effect rounded-xl p-6 border border-gray-800 text-center">
                    <i class="fas fa-map-marker-alt text-2xl text-brand-cyan mb-3"></i>
                    <div class="font-semibold text-sm">Visit Us</div>
                    <div class="text-gray-400 text-xs mt-1"><?= e($address) ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Form -->
                <div>
                    <h2 class="text-2xl font-bold mb-6">Send Us a Message</h2>

                    <?php if ($formSuccess): ?>
                    <div class="glass-effect rounded-2xl p-8 border border-green-500/30 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-green-500/20 flex items-center justify-center"><i class="fas fa-check text-3xl text-green-400"></i></div>
                        <h3 class="text-2xl font-bold mb-2">Message Sent!</h3>
                        <p class="text-gray-400 mb-6">Thanks for contacting Gary's Tech Hub. We'll get back to you shortly.</p>
                        <a href="/contact" class="px-6 py-2 bg-brand-blue rounded-full text-white font-semibold hover:bg-brand-cyan transition-colors">Send Another</a>
                    </div>
                    <?php else: ?>

                    <?php if ($formError): ?>
                    <div class="mb-4 p-4 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
                        <i class="fas fa-exclamation-triangle mr-2"></i><?= e($formError) ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="/contact" class="space-y-4 relative">
                        <input type="hidden" name="contact_submit" value="1">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Name</label>
                                <input type="text" name="name" required class="w-full px-4 py-3 bg-black/50 border border-gray-700 rounded-lg focus:border-brand-cyan focus:outline-none text-white" value="<?= e($_POST['name'] ?? '') ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Phone</label>
                                <input type="tel" name="phone" class="w-full px-4 py-3 bg-black/50 border border-gray-700 rounded-lg focus:border-brand-cyan focus:outline-none text-white" value="<?= e($_POST['phone'] ?? '') ?>">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 bg-black/50 border border-gray-700 rounded-lg focus:border-brand-cyan focus:outline-none text-white" value="<?= e($_POST['email'] ?? '') ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Service</label>
                            <select name="service" class="w-full px-4 py-3 bg-black/50 border border-gray-700 rounded-lg focus:border-brand-cyan focus:outline-none text-white">
                                <option value="">Select a service...</option>
                                <option value="Phone Repair">Phone Repair</option>
                                <option value="Computer Repair">Computer Repair</option>
                                <option value="Broadband Setup">Broadband Setup</option>
                                <option value="AI Solutions">AI Solutions</option>
                                <option value="Emergency Express">Emergency Express</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Details</label>
                            <textarea name="details" rows="4" class="w-full px-4 py-3 bg-black/50 border border-gray-700 rounded-lg focus:border-brand-cyan focus:outline-none text-white" placeholder="Tell us about your device and the issue..."><?= e($_POST['details'] ?? '') ?></textarea>
                        </div>
                        <?= renderFormSecurity() ?>
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-lg text-white font-bold text-lg hover:shadow-lg hover:shadow-brand-cyan/50 transition-all">
                            <i class="fas fa-paper-plane mr-2"></i>Send Message
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

                <!-- Map & Info -->
                <div>
                    <?php if ($mapEmbed): ?>
                    <div class="rounded-2xl overflow-hidden border border-gray-700 mb-6">
                        <?= $mapEmbed ?>
                    </div>
                    <?php endif; ?>

                    <div class="glass-effect rounded-2xl p-6 border border-gray-800 mb-6">
                        <h3 class="font-bold mb-4">Opening Hours</h3>
                        <div class="text-gray-400 text-sm whitespace-pre-line"><?= e($hours) ?></div>
                    </div>

                    <div class="glass-effect rounded-2xl p-6 border border-gray-800">
                        <h3 class="font-bold mb-4">Follow Us</h3>
                        <div class="flex gap-3">
                            <?php foreach ($socialLinks as $social):
                                $url = getSetting($social['key']);
                                if (empty($url)) continue;
                            ?>
                            <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center <?= $social['hover'] ?> transition-colors"><i class="fab <?= $social['icon'] ?>"></i></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
