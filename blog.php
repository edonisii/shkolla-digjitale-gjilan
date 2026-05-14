<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Blog';
$pageDescription = 'Lajme, përditësime dhe artikuj nga Shkolla Digjitale Gjilan.';

$posts = $pdo->query('SELECT * FROM blog_posts WHERE published = 1 ORDER BY created_at DESC')->fetchAll();
$categories = $pdo->query('SELECT DISTINCT category FROM blog_posts WHERE published = 1')->fetchAll(PDO::FETCH_COLUMN);

require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white py-20">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <span class="inline-block bg-white/10 backdrop-blur border border-white/20 text-brand-100 px-4 py-1.5 rounded-full text-sm font-medium mb-6">Blog</span>
    <h1 class="font-display text-4xl md:text-5xl font-bold mb-5">Lajme & Përditësime</h1>
    <p class="text-lg text-brand-100/90 max-w-2xl mx-auto">Lexo mbi aktivitetet, arritjet e nxënësve dhe artikuj edukativë rreth botës së programimit.</p>
  </div>
</section>

<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4">
    <!-- Category filters (visual only — could be linked to ?cat=) -->
    <?php if ($categories): ?>
      <div class="flex flex-wrap items-center gap-2 mb-10">
        <span class="text-sm font-semibold text-slate-600 mr-2">Kategoritë:</span>
        <a href="<?= url('blog.php') ?>" class="bg-brand-600 text-white text-sm font-medium px-4 py-1.5 rounded-full">Të gjitha</a>
        <?php foreach ($categories as $cat): ?>
          <a href="<?= url('blog.php?cat=' . urlencode($cat)) ?>" class="bg-white border border-slate-200 text-slate-700 hover:border-brand-300 hover:text-brand-700 text-sm font-medium px-4 py-1.5 rounded-full transition">
            <?= e($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php
    $filterCat = $_GET['cat'] ?? '';
    $visiblePosts = $filterCat
      ? array_values(array_filter($posts, fn($p) => $p['category'] === $filterCat))
      : $posts;
    ?>

    <?php if (!$visiblePosts): ?>
      <div class="text-center py-20 bg-white rounded-2xl border border-slate-100">
        <p class="text-slate-600">Nuk ka artikuj në këtë kategori për momentin.</p>
      </div>
    <?php else: ?>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-group>
        <?php foreach ($visiblePosts as $p): ?>
          <article data-reveal class="group card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-lg hover:border-brand-200">
            <a href="<?= url('blog-post.php?slug=' . urlencode($p['slug'])) ?>" class="block img-zoom">
              <div class="aspect-video flex items-center justify-center relative overflow-hidden <?= empty($p['image']) ? 'bg-gradient-to-br from-brand-100 via-brand-200 to-brand-300 animate-gradient' : '' ?>">
                <?php if (!empty($p['image'])): ?>
                  <img src="<?= url(e($p['image'])) ?>" alt="<?= e($p['title']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <svg class="w-16 h-16 text-brand-700/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <?php endif; ?>
                <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-brand-700 text-xs font-semibold px-3 py-1 rounded-full"><?= e($p['category']) ?></span>
              </div>
              <div class="p-6">
                <div class="text-xs text-slate-500 mb-2"><?= date('d M Y', strtotime($p['created_at'])) ?> • nga <?= e($p['author']) ?></div>
                <h3 class="font-display font-bold text-lg text-slate-900 mb-2 group-hover:text-brand-700 transition line-clamp-2"><?= e($p['title']) ?></h3>
                <p class="text-sm text-slate-600 line-clamp-3 mb-4"><?= e($p['excerpt']) ?></p>
                <span class="inline-flex items-center gap-1 text-sm font-semibold text-brand-700 group-hover:gap-2 transition-all">
                  Lexo më shumë
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </span>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
