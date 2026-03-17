<?php
$meta = getPageMeta('blog');
$pageTitle = $meta['seo_title'] ?? 'Tech Blog | ' . getSetting('site_name');
$pageDescription = $meta['seo_description'] ?? 'Read our latest tech tips, repair guides, and technology news.';
$pageCanonical = SITE_URL . '/blog';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/nav.php';

$posts = getBlogPosts(20);
$categories = db()->fetchAll("SELECT * FROM blog_categories ORDER BY name");
$featured = !empty($posts) ? $posts[0] : null;
?>

    <div class="pt-28">
        <section class="py-16 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/10 to-transparent"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 font-tech">Tech <span class="gradient-text">Blog</span></h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">Tips, guides, and news from Gary's Tech Hub</p>
            </div>
        </section>
    </div>

    <!-- Categories -->
    <?php if (!empty($categories)): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <div class="flex flex-wrap gap-3 justify-center">
            <span class="px-4 py-2 bg-brand-cyan/20 text-brand-cyan rounded-full text-sm font-semibold border border-brand-cyan/30">All Posts</span>
            <?php foreach ($categories as $cat): ?>
            <span class="px-4 py-2 glass-effect rounded-full text-sm text-gray-400 border border-gray-700 hover:text-brand-cyan hover:border-brand-cyan/30 cursor-pointer transition-all"><?= e($cat['name']) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Featured Post -->
    <?php if ($featured): ?>
    <section class="pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="/blog/<?= e($featured['slug']) ?>" class="block glass-effect rounded-2xl p-8 border border-gray-800 hover:border-brand-cyan/50 transition-all group">
                <span class="inline-block px-3 py-1 bg-brand-cyan/20 text-brand-cyan rounded-full text-xs font-semibold mb-4">Featured</span>
                <h2 class="text-3xl font-bold mb-3 group-hover:text-brand-cyan transition-colors"><?= e($featured['title']) ?></h2>
                <p class="text-gray-400 mb-4 max-w-3xl"><?= e($featured['excerpt']) ?></p>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span><i class="fas fa-user mr-1"></i><?= e($featured['author']) ?></span>
                    <span><i class="fas fa-calendar mr-1"></i><?= date('M j, Y', strtotime($featured['published_at'] ?? $featured['created_at'])) ?></span>
                    <?php if ($featured['read_time']): ?><span><i class="fas fa-clock mr-1"></i><?= e($featured['read_time']) ?></span><?php endif; ?>
                    <?php if ($featured['category_name']): ?><span class="px-2 py-1 bg-gray-800 rounded text-xs"><?= e($featured['category_name']) ?></span><?php endif; ?>
                </div>
            </a>
        </div>
    </section>
    <?php endif; ?>

    <!-- Blog Grid -->
    <section class="py-8 pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach (array_slice($posts, 1) as $post): ?>
                <a href="/blog/<?= e($post['slug']) ?>" class="glass-effect rounded-2xl overflow-hidden border border-gray-800 hover:border-brand-cyan/50 transition-all group">
                    <?php if ($post['featured_image']): ?>
                    <img src="<?= SITE_URL ?>/uploads/<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>" class="w-full h-48 object-cover">
                    <?php else: ?>
                    <div class="w-full h-48 bg-gradient-to-br from-brand-blue/30 to-brand-cyan/10 flex items-center justify-center">
                        <i class="fas fa-newspaper text-4xl text-gray-600"></i>
                    </div>
                    <?php endif; ?>
                    <div class="p-6">
                        <?php if ($post['category_name']): ?>
                        <span class="inline-block px-2 py-1 bg-brand-cyan/20 text-brand-cyan rounded text-xs font-semibold mb-3"><?= e($post['category_name']) ?></span>
                        <?php endif; ?>
                        <h3 class="text-lg font-bold mb-2 group-hover:text-brand-cyan transition-colors"><?= e($post['title']) ?></h3>
                        <p class="text-gray-400 text-sm mb-4"><?= e(truncate($post['excerpt'], 120)) ?></p>
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <span><?= date('M j, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
                            <?php if ($post['read_time']): ?><span><?= e($post['read_time']) ?></span><?php endif; ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
                <?php if (count($posts) <= 1): ?>
                <p class="text-gray-500 col-span-full text-center py-12">More posts coming soon!</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
