<?php
require_once __DIR__ . '/config/db.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE slug = ? AND published = 1 LIMIT 1');
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Artikulli nuk u gjet';
    require __DIR__ . '/includes/header.php';
    echo '<section class="py-32 text-center"><h1 class="font-display text-4xl font-bold text-slate-900 mb-4">404</h1><p class="text-slate-600 mb-6">Artikulli që po kërkoni nuk ekziston.</p><a href="' . url('blog.php') . '" class="text-brand-700 font-semibold hover:underline">← Kthehu te blogu</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $post['title'];
$pageDescription = $post['excerpt'];

$related = $pdo->prepare('SELECT * FROM blog_posts WHERE id != ? AND published = 1 ORDER BY created_at DESC LIMIT 3');
$related->execute([$post['id']]);
$relatedPosts = $related->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<article class="bg-white">
  <!-- Header -->
  <header class="bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white py-16">
    <div class="max-w-3xl mx-auto px-4">
      <a href="<?= url('blog.php') ?>" class="inline-flex items-center gap-2 text-brand-200 hover:text-white text-sm mb-6 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Të gjitha artikujt
      </a>
      <span class="inline-block bg-white/10 backdrop-blur border border-white/20 text-brand-100 text-sm font-medium px-3 py-1 rounded-full mb-4"><?= e($post['category']) ?></span>
      <h1 class="font-display text-3xl md:text-4xl lg:text-5xl font-bold leading-tight mb-5"><?= e($post['title']) ?></h1>
      <div class="flex items-center gap-4 text-brand-100">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center font-semibold text-sm"><?= e(mb_substr($post['author'], 0, 1)) ?></div>
          <span><?= e($post['author']) ?></span>
        </div>
        <span class="text-brand-300">•</span>
        <time class="text-sm"><?= date('d F Y', strtotime($post['created_at'])) ?></time>
      </div>
    </div>
  </header>

  <!-- Body -->
  <div class="py-16">
    <div class="max-w-3xl mx-auto px-4">

      <!-- Hero image -->
      <div class="rounded-2xl mb-10 overflow-hidden img-zoom" data-reveal="scale">
        <?php if (!empty($post['image'])): ?>
          <img src="<?= url(e($post['image'])) ?>"
               alt="<?= e($post['title']) ?>"
               class="w-full aspect-video object-cover">
        <?php else: ?>
          <div class="aspect-video bg-gradient-to-br from-brand-100 via-brand-200 to-brand-300 flex items-center justify-center">
            <svg class="w-20 h-20 text-brand-700/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          </div>
        <?php endif; ?>
      </div>

      <!-- Body -->
      <div class="prose prose-slate prose-lg max-w-none" data-reveal>
        <p class="lead text-xl text-slate-600 leading-relaxed font-medium mb-8"><?= e($post['excerpt']) ?></p>
        <?php
        foreach (explode("\n\n", $post['content']) as $para) {
            $para = trim($para);
            if ($para === '') continue;

            // Render lines starting with "* " as a bullet list
            if (preg_match_all('/^\*\s+(.+)$/m', $para, $m)) {
                echo '<ul class="space-y-2 mb-6 list-none pl-0">';
                foreach ($m[1] as $item) {
                    echo '<li class="flex items-start gap-3 text-slate-700">';
                    echo '<svg class="w-5 h-5 text-brand-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                    echo '<span class="leading-relaxed">' . e(trim($item)) . '</span>';
                    echo '</li>';
                }
                echo '</ul>';
                continue;
            }
            echo '<p class="text-slate-700 leading-relaxed mb-6">' . e($para) . '</p>';
        }
        ?>
      </div>

      <!-- Gallery -->
      <?php if (!empty($post['gallery'])):
        $images = array_filter(array_map('trim', explode(',', $post['gallery'])));
      ?>
        <div class="mt-12">
          <h3 class="font-display font-bold text-xl text-slate-900 mb-5">Foto të nxënësve të tjerë</h3>
          <div class="grid sm:grid-cols-2 gap-4" data-reveal-group>
            <?php foreach ($images as $img): ?>
              <a href="<?= url(e($img)) ?>" target="_blank" data-reveal class="block img-zoom rounded-xl overflow-hidden card-lift shadow-sm hover:shadow-lg">
                <img src="<?= url(e($img)) ?>"
                     alt="<?= e($post['title']) ?>"
                     class="w-full aspect-[4/3] object-cover">
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Share -->
      <div class="mt-12 pt-8 border-t border-slate-200 flex flex-col sm:flex-row items-start sm:items-center gap-4 justify-between">
        <div class="text-slate-600">Ndaje këtë artikull:</div>
        <div class="flex gap-2">
          <a href="https://facebook.com/sharer/sharer.php?u=<?= urlencode($_SERVER['REQUEST_URI']) ?>" target="_blank" class="w-10 h-10 rounded-lg bg-slate-100 hover:bg-brand-600 hover:text-white text-slate-600 flex items-center justify-center transition" aria-label="Facebook">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.261c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
          </a>
          <a href="https://twitter.com/intent/tweet?text=<?= urlencode($post['title']) ?>" target="_blank" class="w-10 h-10 rounded-lg bg-slate-100 hover:bg-brand-600 hover:text-white text-slate-600 flex items-center justify-center transition" aria-label="X">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
          <a href="https://linkedin.com/sharing/share-offsite/?url=<?= urlencode($_SERVER['REQUEST_URI']) ?>" target="_blank" class="w-10 h-10 rounded-lg bg-slate-100 hover:bg-brand-600 hover:text-white text-slate-600 flex items-center justify-center transition" aria-label="LinkedIn">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.063 2.063 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</article>

<!-- Related -->
<?php if ($relatedPosts): ?>
<section class="py-16 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="font-display text-2xl md:text-3xl font-bold text-slate-900 mb-8 text-center">Artikuj të ngjashëm</h2>
    <div class="grid md:grid-cols-3 gap-6">
      <?php foreach ($relatedPosts as $p): ?>
        <article class="group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-lg transition">
          <a href="<?= url('blog-post.php?slug=' . urlencode($p['slug'])) ?>">
            <div class="aspect-video bg-gradient-to-br from-brand-100 to-brand-300"></div>
            <div class="p-5">
              <span class="bg-brand-50 text-brand-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= e($p['category']) ?></span>
              <h3 class="font-display font-bold text-slate-900 mt-3 mb-2 group-hover:text-brand-700 transition"><?= e($p['title']) ?></h3>
              <p class="text-sm text-slate-600 line-clamp-2"><?= e($p['excerpt']) ?></p>
            </div>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
