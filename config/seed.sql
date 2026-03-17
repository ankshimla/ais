-- Gary's Tech Hub CMS - Seed Data

-- ========================================
-- GLOBAL SETTINGS
-- ========================================
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_name', 'Gary''s Tech Hub', 'general'),
('logo', 'images/Garystechhub.jpg.png', 'general'),
('logo_height', '50', 'general'),
('logo_width', 'auto', 'general'),
('primary_color', '#0066cc', 'branding'),
('secondary_color', '#00d4ff', 'branding'),
('accent_color', '#f59e0b', 'branding'),
('header_text', 'Gary''s Tech Hub | Killiney Shopping Centre', 'general'),
('footer_text', '© 2025 Gary''s Tech Hub. All rights reserved.', 'general'),
('phone', '+353 87 645 8519', 'contact'),
('email', 'info@garystechhub.ie', 'contact'),
('address', 'Killiney Shopping Centre, Killiney, Co. Dublin', 'contact'),
('city', 'Killiney', 'contact'),
('county', 'Dublin', 'contact'),
('whatsapp', '353876458519', 'contact'),
('facebook', 'https://www.facebook.com/GarysTechHub', 'social'),
('instagram', 'https://www.instagram.com/garystechhub', 'social'),
('tiktok', 'https://www.tiktok.com/@garystechhub', 'social'),
('youtube', 'https://www.youtube.com/@garystechhub', 'social'),
('linkedin', 'https://www.linkedin.com/company/garystechhub', 'social'),
('twitter', 'https://x.com/garystechhub', 'social'),
('google_maps', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2385.8!2d-6.1064!3d53.2583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sKilliney+Shopping+Centre!5e0!3m2!1sen!4v1" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>', 'contact'),
('hero_heading', 'Your Local Tech Experts', 'homepage'),
('hero_subheading', 'Professional phone repairs, computer services, broadband setup, and AI solutions — all under one roof in Killiney Shopping Centre.', 'homepage'),
('hero_button_text', 'Book a Repair', 'homepage'),
('hero_image', '', 'homepage'),
('homepage_intro', 'From cracked screens to smart home setups, we''ve got you covered with fast, reliable, and affordable tech services.', 'homepage'),
('homepage_cta_heading', 'Ready to Get Started?', 'homepage'),
('homepage_cta_text', 'Visit us in Killiney Shopping Centre or give us a call. We''re here to help with all your tech needs.', 'homepage'),
('business_hours', 'Mon-Fri: 9:00 AM - 6:00 PM\nSat: 10:00 AM - 5:00 PM\nSun: Closed', 'contact')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- ========================================
-- SERVICES - Parent Categories
-- ========================================
INSERT INTO services (id, parent_id, title, slug, short_description, description, icon, price, sort_order) VALUES
(1, NULL, 'Phone Repairs', 'phone-repairs', 'Expert phone repair services for all major brands', 'Professional phone repair services including screen replacement, battery replacement, water damage repair, and more. We fix all major brands including Apple, Samsung, Huawei, and Google.', 'fa-mobile-screen', 'From €29', 1),
(2, NULL, 'Computer Repairs', 'computer-repairs', 'Complete computer repair and maintenance services', 'Comprehensive computer repair services including virus removal, hardware upgrades, data recovery, and OS installation for Windows, macOS, and Linux.', 'fa-laptop', 'From €39', 2),
(3, NULL, 'Broadband Setup', 'broadband-setup', 'Home and business network solutions', 'Complete broadband and networking solutions including home network setup, WiFi optimization, mesh systems, and troubleshooting.', 'fa-wifi', 'From €49', 3),
(4, NULL, 'Phones & Accessories', 'phones-accessories', 'New & refurbished phones and accessories', 'Wide selection of new and refurbished phones, cases, screen protectors, chargers, cables, headphones, and earbuds.', 'fa-headphones', '', 4),
(5, NULL, 'Tech Shop', 'tech-shop', 'Tablets, laptops, and smart devices', 'Browse our selection of tablets, laptops, smart home devices, speakers, audio equipment, gadgets, and tech gifts.', 'fa-store', '', 5),
(6, NULL, 'AI Solutions', 'ai-solutions', 'Smart home and AI automation services', 'Transform your home or business with smart home setup, AI assistant configuration, and automation systems.', 'fa-robot', 'From €79', 6);

-- ========================================
-- SERVICES - Sub-services
-- ========================================
INSERT INTO services (parent_id, title, slug, short_description, price, price_from, icon, sort_order) VALUES
-- Phone Repairs sub-services
(1, 'Screen Replacement', 'screen-replacement', 'Professional screen replacement for all phone models', 'From €49', 49.00, 'fa-mobile-screen-button', 1),
(1, 'Battery Replacement', 'battery-replacement', 'Genuine battery replacement service', 'From €29', 29.00, 'fa-battery-full', 2),
(1, 'Water Damage Repair', 'water-damage-repair', 'Expert water damage diagnosis and repair', 'From €59', 59.00, 'fa-droplet', 3),
(1, 'Charging Port Fix', 'charging-port-fix', 'Charging port repair and replacement', 'From €39', 39.00, 'fa-plug', 4),

-- Computer Repairs sub-services
(2, 'Virus Removal', 'virus-removal', 'Complete virus and malware removal service', 'From €39', 39.00, 'fa-shield-virus', 1),
(2, 'Hardware Upgrades', 'hardware-upgrades', 'RAM, SSD, and component upgrades', 'From €49', 49.00, 'fa-microchip', 2),
(2, 'Data Recovery', 'data-recovery', 'Professional data recovery from damaged drives', 'From €69', 69.00, 'fa-database', 3),
(2, 'OS Installation', 'os-installation', 'Windows, macOS, and Linux installation', 'From €49', 49.00, 'fa-desktop', 4),

-- Broadband sub-services
(3, 'Home Network Setup', 'home-network-setup', 'Complete home network installation and configuration', 'From €49', 49.00, 'fa-house-signal', 1),
(3, 'WiFi Optimization', 'wifi-optimization', 'Optimize your WiFi for maximum speed and coverage', 'From €39', 39.00, 'fa-signal', 2),
(3, 'Mesh Systems', 'mesh-systems', 'Mesh WiFi system installation and setup', 'From €79', 79.00, 'fa-tower-broadcast', 3),
(3, 'Troubleshooting', 'network-troubleshooting', 'Network diagnostics and problem solving', 'From €39', 39.00, 'fa-wrench', 4),

-- Phones & Accessories sub-services
(4, 'New & Refurbished Phones', 'new-refurbished-phones', 'Quality phones at great prices', '', NULL, 'fa-mobile', 1),
(4, 'Cases & Screen Protectors', 'cases-screen-protectors', 'Protective cases and tempered glass', '', NULL, 'fa-shield', 2),
(4, 'Chargers & Cables', 'chargers-cables', 'Original and certified charging accessories', '', NULL, 'fa-charging-station', 3),
(4, 'Headphones & Earbuds', 'headphones-earbuds', 'Wireless and wired audio accessories', '', NULL, 'fa-headphones-simple', 4),

-- Tech Shop sub-services
(5, 'Tablets & Laptops', 'tablets-laptops', 'New and refurbished tablets and laptops', '', NULL, 'fa-tablet-screen-button', 1),
(5, 'Smart Home Devices', 'smart-home-devices', 'Smart speakers, displays, and IoT devices', '', NULL, 'fa-house-laptop', 2),
(5, 'Speakers & Audio', 'speakers-audio', 'Bluetooth speakers and audio equipment', '', NULL, 'fa-volume-high', 3),
(5, 'Gadgets & Gifts', 'gadgets-gifts', 'Cool tech gadgets and gift ideas', '', NULL, 'fa-gift', 4),

-- AI Solutions sub-services
(6, 'Smart Home Setup', 'smart-home-setup', 'Complete smart home installation and configuration', 'From €79', 79.00, 'fa-house-chimney', 1),
(6, 'AI Assistant Configuration', 'ai-assistant-config', 'Setup and configure AI assistants like Alexa and Google', 'From €49', 49.00, 'fa-comments', 2),
(6, 'Automation Systems', 'automation-systems', 'Home and business automation solutions', 'From €99', 99.00, 'fa-gears', 3);

-- ========================================
-- IRELAND LOCATIONS
-- ========================================
INSERT INTO locations (name, slug, county, intro_text, seo_title, seo_description) VALUES
('Dublin', 'dublin', 'Dublin', 'Gary''s Tech Hub proudly serves Dublin and surrounding areas with expert tech repair services. Visit us at Killiney Shopping Centre or contact us for mobile repair services across Dublin.', 'Tech Repairs Dublin | Gary''s Tech Hub', 'Expert phone repairs, computer repairs, and tech services in Dublin. Visit Gary''s Tech Hub at Killiney Shopping Centre.'),
('Cork', 'cork', 'Cork', 'Looking for reliable tech repair services in Cork? Gary''s Tech Hub offers professional phone repairs, computer services, and AI solutions. Contact us today.', 'Tech Repairs Cork | Gary''s Tech Hub', 'Professional phone repairs, computer repairs, and broadband setup services in Cork. Contact Gary''s Tech Hub.'),
('Galway', 'galway', 'Galway', 'Gary''s Tech Hub extends its expert tech services to Galway. From phone screen repairs to smart home setup, we''re here to help.', 'Tech Repairs Galway | Gary''s Tech Hub', 'Phone repairs, computer repairs, and AI solutions in Galway. Expert tech services from Gary''s Tech Hub.'),
('Limerick', 'limerick', 'Limerick', 'Professional tech repair services available in Limerick. Gary''s Tech Hub offers fast, reliable phone and computer repairs.', 'Tech Repairs Limerick | Gary''s Tech Hub', 'Fast phone repairs, computer repairs, and broadband setup in Limerick. Gary''s Tech Hub.'),
('Waterford', 'waterford', 'Waterford', 'Expert tech services in Waterford from Gary''s Tech Hub. Phone repairs, computer services, and more.', 'Tech Repairs Waterford | Gary''s Tech Hub', 'Phone repairs, computer repairs, and tech services in Waterford. Gary''s Tech Hub.'),
('Kerry', 'kerry', 'Kerry', 'Gary''s Tech Hub serves Kerry with professional tech repair and setup services.', 'Tech Repairs Kerry | Gary''s Tech Hub', 'Expert phone and computer repairs in Kerry. Gary''s Tech Hub.'),
('Clare', 'clare', 'Clare', 'Professional tech services in Clare from Gary''s Tech Hub.', 'Tech Repairs Clare | Gary''s Tech Hub', 'Phone repairs, computer repairs, and tech services in Clare.'),
('Meath', 'meath', 'Meath', 'Expert tech repair services in Meath from Gary''s Tech Hub.', 'Tech Repairs Meath | Gary''s Tech Hub', 'Phone repairs and computer services in Meath. Gary''s Tech Hub.'),
('Kildare', 'kildare', 'Kildare', 'Gary''s Tech Hub provides expert tech services across Kildare.', 'Tech Repairs Kildare | Gary''s Tech Hub', 'Professional phone and computer repairs in Kildare.'),
('Wicklow', 'wicklow', 'Wicklow', 'Your local tech experts serving Wicklow. Gary''s Tech Hub offers repairs and tech solutions.', 'Tech Repairs Wicklow | Gary''s Tech Hub', 'Phone repairs and tech services in Wicklow. Gary''s Tech Hub.'),
('Wexford', 'wexford', 'Wexford', 'Gary''s Tech Hub extends expert tech services to Wexford.', 'Tech Repairs Wexford | Gary''s Tech Hub', 'Phone repairs and computer services in Wexford.'),
('Kilkenny', 'kilkenny', 'Kilkenny', 'Professional tech repair services in Kilkenny from Gary''s Tech Hub.', 'Tech Repairs Kilkenny | Gary''s Tech Hub', 'Expert phone and computer repairs in Kilkenny.'),
('Louth', 'louth', 'Louth', 'Gary''s Tech Hub serves Louth with fast, reliable tech services.', 'Tech Repairs Louth | Gary''s Tech Hub', 'Phone repairs and tech services in Louth. Gary''s Tech Hub.'),
('Mayo', 'mayo', 'Mayo', 'Expert tech services in Mayo from Gary''s Tech Hub.', 'Tech Repairs Mayo | Gary''s Tech Hub', 'Phone repairs and computer services in Mayo.'),
('Sligo', 'sligo', 'Sligo', 'Gary''s Tech Hub provides professional tech services across Sligo.', 'Tech Repairs Sligo | Gary''s Tech Hub', 'Phone repairs and tech services in Sligo.'),
('Donegal', 'donegal', 'Donegal', 'Professional tech repair services in Donegal from Gary''s Tech Hub.', 'Tech Repairs Donegal | Gary''s Tech Hub', 'Expert phone and computer repairs in Donegal.'),
('Roscommon', 'roscommon', 'Roscommon', 'Gary''s Tech Hub extends expert tech services to Roscommon.', 'Tech Repairs Roscommon | Gary''s Tech Hub', 'Phone repairs and computer services in Roscommon.'),
('Leitrim', 'leitrim', 'Leitrim', 'Tech repair services in Leitrim from Gary''s Tech Hub.', 'Tech Repairs Leitrim | Gary''s Tech Hub', 'Phone and computer repairs in Leitrim.'),
('Offaly', 'offaly', 'Offaly', 'Gary''s Tech Hub provides tech services across Offaly.', 'Tech Repairs Offaly | Gary''s Tech Hub', 'Phone repairs and tech services in Offaly.'),
('Westmeath', 'westmeath', 'Westmeath', 'Expert tech services in Westmeath from Gary''s Tech Hub.', 'Tech Repairs Westmeath | Gary''s Tech Hub', 'Phone repairs and computer services in Westmeath.'),
('Longford', 'longford', 'Longford', 'Professional tech services in Longford from Gary''s Tech Hub.', 'Tech Repairs Longford | Gary''s Tech Hub', 'Phone and computer repairs in Longford.'),
('Tipperary', 'tipperary', 'Tipperary', 'Gary''s Tech Hub serves Tipperary with expert tech repair services.', 'Tech Repairs Tipperary | Gary''s Tech Hub', 'Phone repairs and tech services in Tipperary.'),
('Carlow', 'carlow', 'Carlow', 'Expert tech repair services in Carlow from Gary''s Tech Hub.', 'Tech Repairs Carlow | Gary''s Tech Hub', 'Phone and computer repairs in Carlow.'),
('Laois', 'laois', 'Laois', 'Gary''s Tech Hub provides professional tech services across Laois.', 'Tech Repairs Laois | Gary''s Tech Hub', 'Phone repairs and tech services in Laois.'),
('Monaghan', 'monaghan', 'Monaghan', 'Professional tech services in Monaghan from Gary''s Tech Hub.', 'Tech Repairs Monaghan | Gary''s Tech Hub', 'Phone and computer repairs in Monaghan.'),
('Cavan', 'cavan', 'Cavan', 'Gary''s Tech Hub extends expert tech services to Cavan.', 'Tech Repairs Cavan | Gary''s Tech Hub', 'Phone repairs and computer services in Cavan.');

-- Link all services to all locations
INSERT INTO location_services (location_id, service_id, is_available)
SELECT l.id, s.id, 1 FROM locations l CROSS JOIN services s WHERE s.parent_id IS NULL;

-- ========================================
-- BLOG CATEGORIES
-- ========================================
INSERT INTO blog_categories (name, slug, description) VALUES
('Phone Tips', 'phone-tips', 'Tips and advice for phone care and maintenance'),
('Computer Help', 'computer-help', 'Computer repair guides and tech advice'),
('Broadband', 'broadband', 'Internet and networking tips'),
('AI & Smart Home', 'ai-smart-home', 'AI technology and smart home guides'),
('Tech News', 'tech-news', 'Latest technology news and updates');

-- ========================================
-- BLOG POSTS
-- ========================================
INSERT INTO blog_posts (title, slug, excerpt, content, category_id, status, author, read_time, published_at) VALUES
('5 Signs Your iPhone Battery Needs Replacing', 'iphone-battery-signs', 'Is your iPhone dying faster than usual? Here are 5 clear signs it''s time for a battery replacement.', '<h2>1. Rapid Battery Drain</h2>\n<p>If your iPhone goes from 100% to 20% within a few hours of normal use, it''s a clear sign your battery is degraded. Apple considers a battery to be consumed when it reaches 80% of its original capacity.</p>\n\n<h2>2. Unexpected Shutdowns</h2>\n<p>Does your iPhone randomly shut off even when the battery shows it still has charge? This is one of the most common signs of a failing battery. The battery can no longer deliver the peak power needed by the processor.</p>\n\n<h2>3. Phone Gets Unusually Hot</h2>\n<p>While some warmth during charging or heavy use is normal, excessive heat during basic tasks like texting or browsing indicates a battery problem. A swollen or damaged battery generates extra heat.</p>\n\n<h2>4. Slow Performance</h2>\n<p>Apple''s iOS includes performance management features that throttle CPU speed when the battery is degraded. If your phone feels sluggish, check Settings > Battery > Battery Health to see your maximum capacity.</p>\n\n<h2>5. Battery Health Below 80%</h2>\n<p>Go to Settings > Battery > Battery Health & Charging. If your Maximum Capacity is below 80%, Apple recommends a battery replacement for optimal performance.</p>\n\n<h2>What Should You Do?</h2>\n<p>If you''re experiencing any of these issues, bring your iPhone to Gary''s Tech Hub. We offer professional battery replacement starting from €29, with genuine parts and a 12-month warranty on all repairs.</p>', 1, 'published', 'Gary', '5 min read', '2025-01-15 10:00:00'),

('How to Speed Up Your Slow Computer', 'speed-up-slow-computer', 'Simple steps to make your computer run faster without spending a fortune.', '<h2>Why Is My Computer So Slow?</h2>\n<p>A slow computer can be caused by many things: too many startup programs, malware, a full hard drive, or outdated hardware. Here''s how to fix it.</p>\n\n<h2>1. Clean Up Startup Programs</h2>\n<p>Too many programs launching at startup can dramatically slow down your boot time. Disable unnecessary startup items in Task Manager (Windows) or System Preferences (Mac).</p>\n\n<h2>2. Upgrade to an SSD</h2>\n<p>The single biggest performance upgrade you can make is replacing your hard drive with a Solid State Drive (SSD). Boot times drop from minutes to seconds.</p>\n\n<h2>3. Add More RAM</h2>\n<p>If your computer has 4GB or less of RAM, upgrading to 8GB or 16GB will make a noticeable difference, especially if you multitask.</p>\n\n<h2>4. Run a Malware Scan</h2>\n<p>Malware running in the background can consume resources and slow everything down. Run a full system scan with reliable anti-malware software.</p>\n\n<h2>Need Help?</h2>\n<p>Bring your computer to Gary''s Tech Hub for a free diagnostic. We''ll identify the bottleneck and recommend the most cost-effective solution.</p>', 2, 'published', 'Gary', '4 min read', '2025-02-01 10:00:00'),

('WiFi Dead Zones? How Mesh Systems Can Help', 'wifi-mesh-systems', 'Eliminate WiFi dead zones in your home with a mesh network system.', '<h2>What Are WiFi Dead Zones?</h2>\n<p>Dead zones are areas in your home where the WiFi signal is weak or non-existent. They''re usually caused by distance from the router, thick walls, or interference from other devices.</p>\n\n<h2>How Mesh Systems Work</h2>\n<p>A mesh WiFi system uses multiple access points placed around your home to create a single, seamless network. Unlike traditional extenders, mesh systems are smart — they route traffic efficiently and maintain consistent speeds throughout your home.</p>\n\n<h2>Benefits of Mesh WiFi</h2>\n<ul>\n<li>Whole-home coverage with no dead zones</li>\n<li>Seamless roaming — your devices switch between nodes automatically</li>\n<li>Easy setup via smartphone app</li>\n<li>Better performance than traditional extenders</li>\n</ul>\n\n<h2>Get Professional Setup</h2>\n<p>Gary''s Tech Hub can assess your home, recommend the right mesh system, and install it for optimal coverage. Contact us for a free consultation.</p>', 3, 'published', 'Gary', '3 min read', '2025-02-15 10:00:00');

-- ========================================
-- FAQS
-- ========================================
INSERT INTO faqs (category, question, answer, sort_order) VALUES
('general', 'Do I need an appointment?', 'No appointment is needed for most services. Simply walk into our shop at Killiney Shopping Centre during business hours. For larger projects or business consultations, we recommend calling ahead.', 1),
('general', 'What are your opening hours?', 'We''re open Monday to Friday 9:00 AM - 6:00 PM, Saturday 10:00 AM - 5:00 PM. We''re closed on Sundays and bank holidays.', 2),
('general', 'Is there parking available?', 'Yes! Free parking is available at Killiney Shopping Centre right outside our shop.', 3),
('repairs', 'How long do repairs take?', 'Most phone screen repairs take 30-60 minutes. Battery replacements take about 20 minutes. Computer repairs vary depending on the issue — we''ll give you an estimate after diagnosis.', 1),
('repairs', 'Do you use genuine parts?', 'Yes, we use high-quality genuine and OEM parts for all repairs. Every repair comes with a 12-month warranty.', 2),
('repairs', 'What''s your warranty policy?', 'All repairs come with a 12-month warranty covering parts and labour. If the same issue reoccurs within the warranty period, we''ll fix it free of charge.', 3),
('repairs', 'Is my data safe during repairs?', 'Absolutely. We never access your personal data during repairs. For data recovery services, all recovered data is handled with strict confidentiality.', 4),
('pricing', 'How much does a phone repair cost?', 'Screen replacements start from €49, battery replacements from €29, and charging port repairs from €39. We offer free diagnostics — bring your phone in and we''ll give you an exact quote.', 1),
('pricing', 'What payment methods do you accept?', 'We accept cash, all major credit/debit cards, Apple Pay, Google Pay, and bank transfer.', 2),
('pricing', 'What is your No Fix No Fee policy?', 'If we can''t fix your device, you don''t pay. It''s that simple. We''ll diagnose the issue for free and only charge if we can successfully repair it.', 3),
('broadband', 'Do you offer home visits?', 'Yes! We offer home visits for broadband setup, network installation, and smart home configuration. Contact us to schedule a visit.', 1),
('broadband', 'What AI services do you offer?', 'We offer smart home setup, AI assistant configuration (Alexa, Google Home, Siri), home automation systems, and business AI integration. Contact us for a consultation.', 2);

-- ========================================
-- TESTIMONIALS
-- ========================================
INSERT INTO testimonials (name, text, rating, sort_order) VALUES
('Sarah M.', 'Absolutely brilliant service! Gary fixed my iPhone screen in under an hour. Professional, friendly, and great value. Highly recommend!', 5, 1),
('James O''Brien', 'Best tech shop in Dublin. They upgraded my laptop with an SSD and it runs like new. The team really knows their stuff.', 5, 2),
('Maria K.', 'Gary set up our whole home mesh WiFi system. No more dead zones! The service was professional and the price was very fair.', 5, 3);

-- ========================================
-- PAGE META
-- ========================================
INSERT INTO page_meta (page_type, page_slug, seo_title, seo_description) VALUES
('home', '', 'Gary''s Tech Hub | Phone Repairs, Computer Repairs & Tech Services in Killiney, Dublin', 'Expert phone repairs, computer repairs, broadband setup, and AI solutions at Killiney Shopping Centre, Dublin. Fast, reliable, affordable tech services.'),
('about', '', 'About Us | Gary''s Tech Hub - Your Local Tech Experts', 'Meet the team behind Gary''s Tech Hub. Professional tech repair services in Killiney Shopping Centre, Dublin.'),
('pricing', '', 'Pricing | Gary''s Tech Hub - Transparent & Affordable', 'Clear, upfront pricing for all our tech services. Free diagnostics, no fix no fee policy, and 12-month warranty on all repairs.'),
('contact', '', 'Contact Us | Gary''s Tech Hub - Killiney Shopping Centre', 'Get in touch with Gary''s Tech Hub. Visit us at Killiney Shopping Centre, call +353 87 645 8519, or send us a message.'),
('blog', '', 'Tech Blog | Gary''s Tech Hub - Tips, Guides & News', 'Read our latest tech tips, repair guides, and technology news from Gary''s Tech Hub.'),
('faq', '', 'FAQ | Gary''s Tech Hub - Frequently Asked Questions', 'Find answers to common questions about our services, pricing, repairs, and policies.');
