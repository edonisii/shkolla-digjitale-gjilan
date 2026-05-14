<?php
require_once __DIR__ . '/config/db.php';

$pageTitle = 'Ballina';
$pageDescription = 'Shkolla Digjitale Gjilan — kurrikulë profesionale e programimit për fëmijë dhe të rinj 8-18 vjeç.';

$courses      = $pdo->query('SELECT * FROM courses WHERE active = 1 ORDER BY display_order ASC')->fetchAll();
$stats        = $pdo->query('SELECT * FROM stats ORDER BY display_order ASC')->fetchAll();
$testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY display_order ASC LIMIT 6')->fetchAll();
$posts        = $pdo->query('SELECT * FROM blog_posts WHERE published = 1 ORDER BY created_at DESC LIMIT 3')->fetchAll();

$heroTagline  = get_setting($pdo, 'hero_tagline');
$heroSubtitle = get_setting($pdo, 'hero_subtitle');

require __DIR__ . '/includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white">
  <div class="absolute inset-0 opacity-20">
    <div class="absolute top-10 left-10 w-72 h-72 bg-brand-400 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-brand-500 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-4 py-20 lg:py-28 grid lg:grid-cols-2 gap-12 items-center">
    <div class="animate-fade-up">
      <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/20 text-brand-100 px-4 py-1.5 rounded-full text-sm font-medium mb-6">
        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
        Regjistrimet janë të hapura për 2025-2026
      </span>
      <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
        <?= e($heroTagline) ?>
      </h1>
      <p class="text-lg md:text-xl text-brand-100/90 mb-8 max-w-xl"><?= e($heroSubtitle) ?></p>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="<?= url('register.php') ?>" data-ripple class="btn-press group inline-flex items-center justify-center gap-2 bg-white text-brand-700 font-semibold px-7 py-3.5 rounded-lg hover:bg-brand-50 transition shadow-lg">
          Regjistrohu Tani
          <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
        <a href="<?= url('courses.php') ?>" class="btn-press inline-flex items-center justify-center gap-2 border-2 border-white/30 hover:bg-white/10 text-white font-semibold px-7 py-3.5 rounded-lg transition">
          Shiko Kurset
        </a>
      </div>

      <div class="grid grid-cols-3 gap-4 mt-12 pt-8 border-t border-white/10" data-reveal-group>
        <?php foreach (array_slice($stats, 0, 3) as $s):
          preg_match('/^(\d+)([+%]?)$/', $s['value'], $m);
          $num = $m[1] ?? '';  $suf = $m[2] ?? '';
        ?>
          <div data-reveal>
            <div class="font-display text-3xl font-bold">
              <?php if ($num !== ''): ?>
                <span data-counter="<?= e($num) ?>" data-suffix="<?= e($suf) ?>">0<?= e($suf) ?></span>
              <?php else: ?>
                <?= e($s['value']) ?>
              <?php endif; ?>
            </div>
            <div class="text-sm text-brand-200 mt-1"><?= e($s['label']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="relative animate-fade-in hidden lg:block">
      <div class="relative bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-6 shadow-2xl">
        <div class="flex gap-1.5 mb-4">
          <span class="w-3 h-3 rounded-full bg-red-400"></span>
          <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
          <span class="w-3 h-3 rounded-full bg-green-400"></span>
        </div>
        <pre class="text-sm text-brand-100 font-mono leading-relaxed overflow-hidden"><code><span class="text-pink-300">function</span> <span class="text-yellow-300">programmer</span>() {
  <span class="text-pink-300">const</span> shkolla = <span class="text-green-300">"Shkolla Digjitale Gjilan"</span>;
  <span class="text-pink-300">const</span> mosha    = [<span class="text-orange-300">8, 9, 10, 11, 12, 13</span>,
                   <span class="text-orange-300">14, 15, 16, 17, 18</span>];
  <span class="text-pink-300">const</span> teknologjite = [
    <span class="text-green-300">"HTML"</span>, <span class="text-green-300">"CSS"</span>, <span class="text-green-300">"JavaScript"</span>,
    <span class="text-green-300">"Python"</span>, <span class="text-green-300">"React Native"</span>
  ];
  <span class="text-pink-300">return</span> <span class="text-yellow-300">buildFuture</span>(shkolla, mosha);
}

<span class="text-slate-500">// Mëso. Krijo. Frymëzo.</span></code></pre>
      </div>
      <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-brand-400 to-brand-600 rounded-2xl rotate-12 opacity-50 blur-2xl"></div>
    </div>
  </div>
</section>

<!-- ===== STATS ===== -->
<section class="bg-white py-16 -mt-1">
  <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-group>
    <?php foreach ($stats as $s):
      preg_match('/^(\d+)(.*)$/', $s['value'], $m);
      $num = $m[1] ?? '';  $suf = $m[2] ?? '';
    ?>
      <div data-reveal class="card-lift bg-white border border-slate-100 rounded-2xl p-6 text-center shadow-sm hover:shadow-lg hover:border-brand-200">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-100 text-brand-700 flex items-center justify-center mb-4 hover-wiggle">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
        </div>
        <div class="font-display text-3xl font-bold text-brand-900">
          <?php if ($num !== ''): ?>
            <span data-counter="<?= e($num) ?>" data-suffix="<?= e($suf) ?>">0<?= e($suf) ?></span>
          <?php else: ?>
            <?= e($s['value']) ?>
          <?php endif; ?>
        </div>
        <div class="text-sm text-slate-500 mt-1"><?= e($s['label']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== ABOUT SHORT ===== -->
<section class="py-20 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center">
    <div data-reveal="left">
      <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Rreth Nesh</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2 mb-5">Përgatisim ekspertët e ardhshëm të teknologjisë</h2>
      <p class="text-slate-600 leading-relaxed mb-4">Shkolla Digjitale Gjilan është një institucion arsimor jashtëshkollor i specializuar në mësimin e programimit për fëmijë dhe të rinj. Përmes një kurrikule të strukturuar dhe metodologjive moderne, ne ndihmojmë nxënësit të zhvillojnë aftësitë e tyre teknologjike që në moshë të hershme.</p>
      <p class="text-slate-600 leading-relaxed mb-6">Misioni ynë është të bëjmë programimin të arritshëm, argëtues dhe praktik për çdo fëmijë në Gjilan dhe rrethinë.</p>

      <ul class="space-y-3 mb-8">
        <?php foreach (['Mësues të kualifikuar me përvojë në industri', 'Klasa me numër të vogël nxënësish', 'Projekte praktike që ndërtojnë portfolio reale', 'Mësim fizik në qendrën tonë në Gjilan'] as $item): ?>
          <li class="flex items-start gap-3">
            <svg class="w-5 h-5 text-brand-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="text-slate-700"><?= $item ?></span>
          </li>
        <?php endforeach; ?>
      </ul>

      <a href="<?= url('about.php') ?>" class="inline-flex items-center gap-2 text-brand-700 font-semibold hover:gap-3 transition-all">
        Mëso më shumë rreth nesh
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
      </a>
    </div>

    <div class="grid grid-cols-2 gap-4" data-reveal="right">
      <div class="space-y-4">
        <div class="aspect-square bg-gradient-to-br from-brand-500 to-brand-700 animate-gradient rounded-2xl flex items-center justify-center text-white p-6 card-lift card-shine">
          <div>
            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <div class="font-display font-bold text-xl">Mësim Praktik</div>
            <p class="text-brand-100 text-sm mt-1">Mëso duke ndërtuar projekte reale</p>
          </div>
        </div>
        <div class="aspect-square rounded-2xl overflow-hidden shadow-sm">
          <img src="<?= url('assets/images/image2.jfif') ?>"
               alt="Nxënësit duke punuar bashkë"
               class="w-full h-full object-cover">
        </div>
      </div>
      <div class="space-y-4 mt-8">
        <div class="aspect-square rounded-2xl overflow-hidden shadow-sm">
          <img src="<?= url('assets/images/image3.jfif') ?>"
               alt="Nxënësit në mjediset e Shkollës Digjitale Gjilan"
               class="w-full h-full object-cover">
        </div>
        <div class="aspect-square bg-gradient-to-br from-brand-600 to-brand-900 rounded-2xl flex items-center justify-center text-white p-6">
          <div>
            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <div class="font-display font-bold text-xl">Inovacion</div>
            <p class="text-brand-100 text-sm mt-1">Teknologjitë më të reja</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== COURSES ===== -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center max-w-2xl mx-auto mb-14">
      <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Kurrikula Jonë</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2 mb-4">Programe për Çdo Moshë</h2>
      <p class="text-slate-600">Katër nivele të strukturuara me kujdes, secili i ndërtuar mbi tjetrin, që fëmijët të rriten me teknologjinë nga blloqet vizuale tek aplikacionet profesionale.</p>
      <div class="inline-flex items-center gap-2 mt-5 bg-amber-50 border border-amber-200 text-amber-900 px-4 py-2 rounded-full text-sm">
        <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><strong>€40/muaj</strong> për fëmijë • <strong>€35/secili</strong> nëse regjistrohen dy fëmijë</span>
      </div>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-group>
      <?php foreach ($courses as $i => $c):
        // Big-age heading — uppercase the age_group
        $ageHeading = mb_strtoupper(str_replace('vjeç', 'VJEÇ', $c['age_group']));
      ?>
        <div data-reveal class="group card-lift bg-white border border-slate-100 rounded-2xl p-7 hover:border-brand-300 hover:shadow-xl transition relative overflow-hidden flex flex-col">
          <div class="absolute -top-10 -right-10 w-40 h-40 bg-brand-50 rounded-full opacity-0 group-hover:opacity-100 transition"></div>

          <div class="relative flex-1 flex flex-col">
            <!-- Label -->
            <div class="text-xs font-bold text-brand-600 tracking-widest uppercase mb-2">Planprogrami për grupmoshat</div>

            <!-- Big age heading -->
            <h3 class="font-display font-extrabold text-3xl lg:text-4xl text-brand-900 leading-tight mb-5"><?= e($ageHeading) ?></h3>

            <!-- Checklist -->
            <ul class="space-y-3 text-sm text-slate-700 mb-6 flex-1">
              <li class="flex items-start gap-2.5">
                <svg class="w-5 h-5 text-brand-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span><strong class="text-slate-900">Përmbajtja:</strong> <?= e($c['short_desc']) ?></span>
              </li>
              <li class="flex items-start gap-2.5">
                <svg class="w-5 h-5 text-brand-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span><strong class="text-slate-900">Periudha:</strong> Shtator - Korrik (10 muaj/vit akademik)</span>
              </li>
              <li class="flex items-start gap-2.5">
                <svg class="w-5 h-5 text-brand-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span><strong class="text-slate-900">Intenziteti:</strong> 3 orë akademike në javë</span>
              </li>
              <li class="flex items-start gap-2.5">
                <svg class="w-5 h-5 text-brand-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span><strong class="text-slate-900">Grupi:</strong> 8-20 nxënës</span>
              </li>
              <li class="flex items-start gap-2.5">
                <svg class="w-5 h-5 text-brand-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span><strong class="text-slate-900">Metoda:</strong> Fizikisht në qendër</span>
              </li>
            </ul>

            <!-- CTAs -->
            <div class="flex items-center gap-4 pt-5 border-t border-slate-100">
              <a href="<?= url('register.php?course=' . (int)$c['id']) ?>" data-ripple class="btn-press inline-flex items-center justify-center gap-1 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition shadow">
                Regjistrohu
              </a>
              <a href="<?= url('courses.php') ?>" class="text-sm font-bold text-brand-700 hover:text-brand-900 inline-flex items-center gap-1 uppercase tracking-wide underline underline-offset-4 decoration-2 hover:gap-2 transition-all">
                Më shumë
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-10">
      <a href="<?= url('courses.php') ?>" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-7 py-3 rounded-lg transition shadow">
        Të gjitha kurset
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="py-20 bg-gradient-to-b from-slate-50 to-white">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center max-w-2xl mx-auto mb-14">
      <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Komente nga Komuniteti</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2 mb-4">Çfarë thonë prindërit dhe nxënësit</h2>
      <p class="text-slate-600">Komente të vërteta nga prindërit dhe nxënësit tanë, të publikuara në Google Maps.</p>
      <a href="https://maps.app.goo.gl/cXp6CtrSTnq9zrmN7" target="_blank" rel="noopener" class="inline-flex items-center gap-2 mt-5 bg-white border border-slate-200 hover:border-brand-300 hover:shadow text-slate-700 px-4 py-2 rounded-full text-sm transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M22 11.08V12a10 10 0 11-5.93-9.14" stroke="#4285F4" stroke-width="2" stroke-linecap="round"/><path d="M9 12l3 3L22 5" stroke="#34A853" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Shih të gjitha në Google Maps
      </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-group>
      <?php foreach ($testimonials as $t): ?>
        <div data-reveal="scale" class="card-lift bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:border-brand-200">
          <svg class="w-8 h-8 text-brand-300 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
          <p class="text-slate-700 leading-relaxed mb-6">"<?= e($t['content']) ?>"</p>
          <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-brand-400 to-brand-700 flex items-center justify-center text-white font-display font-bold">
              <?= e(mb_substr($t['name'], 0, 1)) ?>
            </div>
            <div>
              <div class="font-semibold text-slate-900"><?= e($t['name']) ?></div>
              <div class="text-xs text-slate-500"><?= e($t['role']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== BLOG TEASER ===== -->
<?php if ($posts): ?>
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12">
      <div>
        <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Blog</span>
        <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2">Lajme & Përditësime</h2>
      </div>
      <a href="<?= url('blog.php') ?>" class="text-brand-700 font-semibold inline-flex items-center gap-2 hover:gap-3 transition-all">
        Shiko të gjitha
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
      </a>
    </div>

    <div class="grid md:grid-cols-3 gap-6" data-reveal-group>
      <?php foreach ($posts as $p): ?>
        <article data-reveal class="group card-lift rounded-2xl overflow-hidden bg-white border border-slate-100 hover:shadow-lg hover:border-brand-200">
          <a href="<?= url('blog-post.php?slug=' . urlencode($p['slug'])) ?>" class="block img-zoom">
            <div class="aspect-video flex items-center justify-center <?= empty($p['image']) ? 'bg-gradient-to-br from-brand-100 via-brand-200 to-brand-300 animate-gradient' : '' ?>">
              <?php if (!empty($p['image'])): ?>
                <img src="<?= url(e($p['image'])) ?>" alt="<?= e($p['title']) ?>" class="w-full h-full object-cover">
              <?php else: ?>
                <svg class="w-16 h-16 text-brand-600/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
              <?php endif; ?>
            </div>
            <div class="p-6">
              <div class="flex items-center gap-3 text-xs text-slate-500 mb-3">
                <span class="bg-brand-50 text-brand-700 font-semibold px-2.5 py-1 rounded-full"><?= e($p['category']) ?></span>
                <span><?= date('d M Y', strtotime($p['created_at'])) ?></span>
              </div>
              <h3 class="font-display font-bold text-lg text-slate-900 mb-2 group-hover:text-brand-700 transition"><?= e($p['title']) ?></h3>
              <p class="text-sm text-slate-600 line-clamp-3"><?= e($p['excerpt']) ?></p>
            </div>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
