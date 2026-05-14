<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Kurset';
$pageDescription = 'Të gjitha kurset e programimit në Shkollën Digjitale Gjilan, të ndara sipas moshës dhe nivelit.';
$courses = $pdo->query('SELECT * FROM courses WHERE active = 1 ORDER BY display_order ASC')->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white py-20">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <span class="inline-block bg-white/10 backdrop-blur border border-white/20 text-brand-100 px-4 py-1.5 rounded-full text-sm font-medium mb-6">Programet Tona</span>
    <h1 class="font-display text-4xl md:text-5xl font-bold mb-5">Kurset e Programimit</h1>
    <p class="text-lg text-brand-100/90 max-w-2xl mx-auto">Katër programe të kompletuara që mbulojnë moshat 8-18 vjeç. Çdo nivel ndërtohet mbi tjetrin, duke krijuar një rrugëtim të plotë në botën e teknologjisë.</p>
  </div>
</section>

<!-- Family discount banner -->
<section class="bg-gradient-to-r from-amber-50 via-orange-50 to-amber-50 border-y border-amber-200">
  <div class="max-w-6xl mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-center gap-3 text-center">
    <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    </div>
    <div>
      <span class="font-display font-bold text-amber-900">Ofertë familjare:</span>
      <span class="text-amber-900">Çdo kurs €40/muaj — <strong>€35/fëmijë</strong> nëse regjistrohen dy fëmijë.</span>
    </div>
  </div>
</section>

<!-- Course list -->
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-4 space-y-12">
    <?php foreach ($courses as $i => $c): ?>
      <div class="grid lg:grid-cols-5 gap-8 items-center <?= $i % 2 ? 'lg:[direction:rtl]' : '' ?>">
        <div data-reveal="<?= $i % 2 ? 'right' : 'left' ?>" class="lg:col-span-2 [direction:ltr]">
          <div class="relative aspect-[4/3] rounded-2xl overflow-hidden bg-gradient-to-br from-brand-500 via-brand-600 to-brand-800 animate-gradient p-10 flex items-center justify-center text-white card-lift card-shine">
            <span class="font-display font-bold text-[8rem] text-white/10 absolute top-0 right-4 leading-none"><?= $i+1 ?></span>
            <div class="relative text-center">
              <svg class="w-20 h-20 mx-auto mb-4 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
              <div class="font-display text-xl font-bold"><?= e($c['age_group']) ?></div>
              <div class="text-sm text-brand-100 mt-1"><?= e($c['duration']) ?></div>
            </div>
          </div>
        </div>

        <div data-reveal="<?= $i % 2 ? 'left' : 'right' ?>" class="lg:col-span-3 [direction:ltr]">
          <div class="flex flex-wrap items-center gap-2 mb-3">
            <span class="bg-brand-50 text-brand-700 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">Niveli <?= $i+1 ?></span>
            <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full"><?= e($c['price']) ?></span>
          </div>
          <h2 class="font-display text-2xl md:text-3xl font-bold text-slate-900 mb-3"><?= e($c['title']) ?></h2>
          <p class="text-slate-600 leading-relaxed mb-5"><?= e($c['description']) ?></p>

          <?php if ($c['technologies']): ?>
            <div class="mb-5">
              <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Teknologjitë</div>
              <div class="flex flex-wrap gap-2">
                <?php foreach (explode(',', $c['technologies']) as $tech): ?>
                  <span class="bg-slate-100 text-slate-700 text-sm px-3 py-1 rounded-md"><?= e(trim($tech)) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <div class="grid sm:grid-cols-3 gap-3 mb-6">
            <div class="flex items-center gap-2 text-sm text-slate-600">
              <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <?= e($c['duration']) ?>
            </div>
            <div class="flex items-center gap-2 text-sm text-slate-600">
              <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              8-20 nxënës
            </div>
            <div class="flex items-center gap-2 text-sm text-slate-600">
              <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M9 7H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
              Certifikatë
            </div>
          </div>

          <a href="<?= url('register.php?course=' . $c['id']) ?>" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-lg transition shadow">
            Regjistrohu për këtë kurs
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- FAQ -->
<section class="py-20 bg-slate-50">
  <div class="max-w-3xl mx-auto px-4">
    <div class="text-center mb-10">
      <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">FAQ</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2">Pyetjet më të shpeshta</h2>
    </div>
    <div class="space-y-3">
      <?php
      $faqs = [
        ['q' => 'Sa kushtojnë kurset?', 'a' => 'Çmimi është €40/muaj për çdo kurs. Nëse regjistrohen dy fëmijë, çmimi është €35/muaj për secilin fëmijë. Të gjitha kurset përfshijnë materialet, projektet dhe certifikatën përfundimtare.'],
        ['q' => 'A duhet të ketë fëmija laptop?', 'a' => 'Jo — të gjithë kompjuterët dhe pajisjet e nevojshme i ofrojmë ne në qendrën tonë në Gjilan. Fëmija vjen vetëm me dëshirën për të mësuar.'],
        ['q' => 'Si organizohen orët?', 'a' => 'Ne ofrojmë orare të shumta dhe grupe të ndryshme nga e hëna deri të premten — paradite, pasdite dhe mbrëmje. Çdo nivel ka 3 orë mësimore në javë, dhe ju mund të zgjidhni grupin që i përshtatet më mirë orarit shkollor të fëmijës. Na kontaktoni për të parë grupet aktualisht të disponueshme.'],
        ['q' => 'A mund të bashkohet mesi i vitit?', 'a' => 'Po — ne fillojmë grupe të reja çdo muaj, kështu që nuk është nevoja të prisni fillimin e vitit shkollor. Na kontaktoni dhe ju njoftojmë për grupin e radhës që fillon.'],
        ['q' => 'Ku zhvillohet mësimi?', 'a' => 'I gjithë mësimi zhvillohet fizikisht në qendrën tonë në Gjilan, ku fëmijët mësojnë në një ambient profesional së bashku me bashkëmoshatarët dhe mësuesit.'],
      ];
      foreach ($faqs as $i => $f):
      ?>
        <details class="group bg-white rounded-xl border border-slate-100 overflow-hidden">
          <summary class="cursor-pointer px-5 py-4 font-semibold text-slate-900 flex items-center justify-between hover:bg-slate-50 transition">
            <?= e($f['q']) ?>
            <svg class="w-5 h-5 text-brand-600 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </summary>
          <div class="px-5 pb-5 text-slate-600 leading-relaxed"><?= e($f['a']) ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
