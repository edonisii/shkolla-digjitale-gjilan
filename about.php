<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Rreth Nesh';
$pageDescription = 'Mëso historinë, misionin dhe vlerat e Shkollës Digjitale Gjilan.';
$instructors = $pdo->query('SELECT * FROM instructors WHERE active = 1 ORDER BY display_order ASC')->fetchAll();
$stats = $pdo->query('SELECT * FROM stats ORDER BY display_order ASC')->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white py-20">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <span class="inline-block bg-white/10 backdrop-blur border border-white/20 text-brand-100 px-4 py-1.5 rounded-full text-sm font-medium mb-6">Rreth Nesh</span>
    <h1 class="font-display text-4xl md:text-5xl font-bold mb-5">Mëso, krijo, frymëzo në Gjilan</h1>
    <p class="text-lg text-brand-100/90 max-w-2xl mx-auto">Ne besojmë se çdo fëmijë meriton mundësinë të mësojë programimin dhe të ndërtojë të ardhmen e tij me teknologjinë.</p>
  </div>
</section>

<!-- Story -->
<section class="py-20 bg-white">
  <div class="max-w-5xl mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center">
    <div>
      <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Historia Jonë</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2 mb-5">Kemi ndërtuar një urë mes fëmijëve dhe teknologjisë</h2>
      <p class="text-slate-600 leading-relaxed mb-4">Shkolla Digjitale Gjilan u themelua me një vizion të qartë: të bëjë programimin të arritshëm për çdo fëmijë dhe të ri në qytetin tonë. Ne jemi pjesë e një rrjeti më të gjerë shkollash digjitale që veprojnë në mbarë Kosovën dhe Maqedoninë e Veriut, me përvojë të dëshmuar në edukimin teknologjik.</p>
      <p class="text-slate-600 leading-relaxed">Kurrikula jonë është krijuar nga zhvillues profesionistë dhe pedagogë me përvojë, duke siguruar që nxënësit jo vetëm mësojnë teknologjinë e sotme, por edhe zhvillojnë mënyrën e të menduarit që do t'i shërbejë në çdo karrierë.</p>
    </div>
    <div data-reveal="right" class="relative">
      <div class="img-zoom rounded-2xl overflow-hidden shadow-xl ring-1 ring-slate-200/50">
        <img src="<?= url('assets/images/rrethnesh.jfif') ?>"
             alt="Shkolla Digjitale Gjilan — ambienti dhe nxënësit tanë"
             class="w-full aspect-[4/3] object-cover">
      </div>
      <!-- Decorative accent -->
      <div class="absolute -bottom-5 -right-5 w-32 h-32 bg-brand-500/20 rounded-2xl -z-10 blur-2xl"></div>
      <div class="absolute -top-5 -left-5 w-24 h-24 bg-brand-300/30 rounded-full -z-10 blur-2xl"></div>
    </div>
  </div>
</section>

<!-- Mission / Vision / Values -->
<section class="py-20 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center max-w-2xl mx-auto mb-14">
      <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Çfarë na drejton</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2">Misioni, Vizioni & Vlerat</h2>
    </div>
    <div class="grid md:grid-cols-3 gap-6" data-reveal-group>

      <div data-reveal class="card-lift bg-white rounded-2xl p-7 border border-slate-100 hover:shadow-lg hover:border-brand-200">
        <div class="w-14 h-14 rounded-2xl bg-brand-100 text-brand-700 flex items-center justify-center mb-5">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 5.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <h3 class="font-display font-bold text-xl text-slate-900 mb-3">Misioni</h3>
        <p class="text-slate-600 leading-relaxed">Të ofrojmë edukim cilësor në programim që përgatit gjeneratën e re për sfidat e shoqërisë digjitale dhe ekonomisë së dijes.</p>
      </div>

      <div data-reveal class="card-lift bg-white rounded-2xl p-7 border border-slate-100 hover:shadow-lg hover:border-brand-200">
        <div class="w-14 h-14 rounded-2xl bg-brand-100 text-brand-700 flex items-center justify-center mb-5">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </div>
        <h3 class="font-display font-bold text-xl text-slate-900 mb-3">Vizioni</h3>
        <p class="text-slate-600 leading-relaxed">Të bëhemi qendra kryesore e edukimit teknologjik për fëmijë dhe të rinj në rajonin tonë, duke krijuar liderët e nesërm të industrisë.</p>
      </div>

      <div data-reveal class="card-lift bg-white rounded-2xl p-7 border border-slate-100 hover:shadow-lg hover:border-brand-200">
        <div class="w-14 h-14 rounded-2xl bg-brand-100 text-brand-700 flex items-center justify-center mb-5">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
        </div>
        <h3 class="font-display font-bold text-xl text-slate-900 mb-3">Vlerat</h3>
        <p class="text-slate-600 leading-relaxed">Cilësi, përkushtim, kreativitet, përfshirje. Çdo nxënës është i rëndësishëm dhe çdo projekt është një hap përpara.</p>
      </div>

    </div>
  </div>
</section>

<!-- Why us -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center max-w-2xl mx-auto mb-14">
      <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Pse Ne</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-2">Çfarë na bën të veçantë</h2>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-group>
      <?php
      $features = [
        ['title' => 'Mësues të Industrisë', 'desc' => 'Mësuesit tanë janë zhvillues aktivë me përvojë të vërtetë në kompani teknologjike.', 'icon' => 'M12 14l9-5-9-5-9 5 9 5z'],
        ['title' => 'Klasa të Vogla', 'desc' => 'Grupe 8-20 nxënësish për vëmendje individuale dhe ritëm të personalizuar.', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857'],
        ['title' => 'Projekte Reale', 'desc' => 'Çdo nxënës del me një portfolio konkret të projekteve të publikuara në internet.', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['title' => 'Pajisjet i Ofrojmë Ne', 'desc' => 'Të gjithë kompjuterët dhe pajisjet janë në dispozicion në qendrën tonë në Gjilan — fëmija vjen vetëm me dëshirën për të mësuar.', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
      ];
      foreach ($features as $f):
      ?>
        <div data-reveal class="group text-center p-6 card-lift rounded-2xl hover:bg-white hover:shadow-md">
          <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white flex items-center justify-center mb-4 group-hover:scale-110 group-hover:-rotate-6 transition-transform duration-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $f['icon'] ?>"/></svg>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900 mb-2"><?= $f['title'] ?></h3>
          <p class="text-sm text-slate-600 leading-relaxed"><?= $f['desc'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<?php require __DIR__ . '/includes/footer.php'; ?>
