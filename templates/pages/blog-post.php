<?php
$slug = $_GET['slug'] ?? '';
$post = getBlogPostBySlug($slug);
if (!$post) { http_response_code(404); require __DIR__ . '/404.php'; return; }

$pageTitle = $post['seo_title'] ?: $post['title'] . ' | ' . getSetting('site_name');
$pageDescription = $post['seo_description'] ?: $post['excerpt'];
$pageCanonical = SITE_URL . '/blog/' . $post['slug'];
if ($post['featured_image']) $ogImage = SITE_URL . '/uploads/' . $post['featured_image'];

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';

$relatedPosts = db()->fetchAll(
    "SELECT * FROM blog_posts WHERE id != ? AND status = 'published' ORDER BY published_at DESC LIMIT 3",
    [$post['id']]
);
?>

    <div class="pt-24 pb-4">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-500 mb-6">
                <a href="/" class="hover:text-brand-cyan">Home</a> /
                <a href="/blog" class="hover:text-brand-cyan">Blog</a> /
                <span class="text-white"><?= e($post['title']) ?></span>
            </nav>
        </div>
    </div>

    <article class="py-8 pb-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <?php if ($post['category_name']): ?>
                <span class="inline-block px-3 py-1 bg-brand-cyan/20 text-brand-cyan rounded-full text-xs font-semibold mb-4"><?= e($post['category_name']) ?></span>
                <?php endif; ?>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-tech"><?= e($post['title']) ?></h1>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span><i class="fas fa-user mr-1"></i><?= e($post['author']) ?></span>
                    <span><i class="fas fa-calendar mr-1"></i><?= date('M j, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
                    <?php if ($post['read_time']): ?><span><i class="fas fa-clock mr-1"></i><?= e($post['read_time']) ?></span><?php endif; ?>
                </div>
            </div>

            <!-- Featured Image -->
            <?php if ($post['featured_image']): ?>
            <div class="mb-8 rounded-2xl overflow-hidden border border-gray-700">
                <img src="<?= SITE_URL ?>/uploads/<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>" class="w-full h-auto">
            </div>
            <?php endif; ?>

            <!-- Content -->
            <div class="prose prose-invert max-w-none text-gray-300 leading-relaxed">
                <style>
                    .prose h2 { color: #fff; font-size: 1.5rem; font-weight: 700; margin-top: 2rem; margin-bottom: 0.75rem; }
                    .prose h3 { color: #fff; font-size: 1.25rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.5rem; }
                    .prose p { margin-bottom: 1rem; }
                    .prose ul, .prose ol { margin-bottom: 1rem; padding-left: 1.5rem; }
                    .prose li { margin-bottom: 0.5rem; }
                    .prose a { color: #00d4ff; text-decoration: underline; }
                    .prose strong { color: #fff; }
                </style>
                <?= $post['content'] ?>
            </div>

            <!-- Author & Share -->
            <div class="mt-12 pt-8 border-t border-gray-800">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-brand-blue to-brand-cyan rounded-full flex items-center justify-center text-white font-bold">
                            <?= strtoupper(substr($post['author'], 0, 1)) ?>
                        </div>
                        <div>
                            <div class="font-semibold"><?= e($post['author']) ?></div>
                            <div class="text-sm text-gray-500"><?= e(getSetting('site_name')) ?></div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/sharer.php?u=<?= urlencode($pageCanonical) ?>" target="_blank" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode($pageCanonical) ?>&text=<?= urlencode($post['title']) ?>" target="_blank" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-sky-500 transition-colors"><i class="fab fa-x-twitter"></i></a>
                        <a href="https://wa.me/?text=<?= urlencode($post['title'] . ' ' . $pageCanonical) ?>" target="_blank" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-green-600 transition-colors"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-12 glass-effect rounded-2xl p-8 border border-brand-cyan/30 bg-gradient-to-br from-brand-blue/10 to-brand-cyan/5 text-center">
                <h3 class="text-2xl font-bold mb-2">Need Help With Your Tech?</h3>
                <p class="text-gray-400 mb-6">Contact Gary's Tech Hub for fast, reliable tech services.</p>
                <a href="/contact" class="px-8 py-3 bg-gradient-to-r from-brand-blue to-brand-cyan rounded-full text-white font-bold hover:shadow-lg hover:shadow-brand-cyan/50 transition-all inline-block">
                    <i class="fas fa-calendar-check mr-2"></i>Book Now
                </a>
            </div>

            <!-- Related Posts -->
            <?php if (!empty($relatedPosts)): ?>
            <div class="mt-16">
                <h3 class="text-2xl font-bold mb-6">Related Posts</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <?php foreach ($relatedPosts as $rel): ?>
                    <a href="/blog/<?= e($rel['slug']) ?>" class="glass-effect rounded-xl p-4 border border-gray-800 hover:border-brand-cyan/50 transition-all group">
                        <h4 class="font-bold mb-2 group-hover:text-brand-cyan transition-colors"><?= e($rel['title']) ?></h4>
                        <p class="text-gray-400 text-sm"><?= e(truncate($rel['excerpt'], 80)) ?></p>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </article>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
