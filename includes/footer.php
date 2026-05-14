<?php if (!isset($pdo)) { require_once __DIR__ . '/../config/db.php'; } ?>

<!-- ===== CTA strip ===== -->
<?php if (current_page() !== 'register' && current_page() !== 'contact'): ?>
<section class="bg-gradient-to-r from-brand-700 via-brand-600 to-brand-700 animate-gradient text-white">
  <div class="max-w-7xl mx-auto px-4 py-14 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
    <div data-reveal="left">
      <h3 class="font-display text-2xl md:text-3xl font-bold">Gati të fillosh udhëtimin në programim?</h3>
      <p class="text-brand-100 mt-2">Regjistrohu sot dhe rezervo vendin tënd në gjeneratën e re të zhvilluesve.</p>
    </div>
    <div class="flex flex-col sm:flex-row gap-3" data-reveal="right">
      <a href="<?= url('register.php') ?>" data-ripple class="btn-press bg-white text-brand-700 font-semibold px-6 py-3 rounded-lg hover:bg-brand-50 transition shadow-lg">Regjistrohu Tani</a>
      <a href="<?= url('contact.php') ?>" class="btn-press border-2 border-white/80 text-white font-semibold px-6 py-3 rounded-lg hover:bg-white/10 transition">Na Kontakto</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== Footer ===== -->
<footer class="bg-brand-950 text-slate-300 pt-16 pb-8">
  <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

    <div>
      <a href="<?= url('index.php') ?>" class="inline-flex items-center mb-4">
        <img src="<?= url('assets/images/logo.webp') ?>"
             alt="Shkolla Digjitale Gjilan"
             class="h-14 w-auto">
      </a>
      <p class="text-sm leading-relaxed">Kurrikulë profesionale e programimit për fëmijë dhe të rinj 8-18 vjeç. Përgatisim gjeneratën e ardhshme të ekspertëve të teknologjisë.</p>
      <div class="flex items-center gap-3 mt-5">
        <a href="<?= e(get_setting($pdo,'facebook','#')) ?>" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-600 flex items-center justify-center transition" aria-label="Facebook">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.261c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
        </a>
        <a href="<?= e(get_setting($pdo,'instagram','#')) ?>" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-600 flex items-center justify-center transition" aria-label="Instagram">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.336 3.608 1.311.975.975 1.249 2.242 1.311 3.608.058 1.266.069 1.646.069 4.85s-.012 3.584-.069 4.85c-.062 1.366-.336 2.633-1.311 3.608-.975.975-2.242 1.249-3.608 1.311-1.266.058-1.646.069-4.85.069s-3.584-.012-4.85-.069c-1.366-.062-2.633-.336-3.608-1.311-.975-.975-1.249-2.242-1.311-3.608C2.175 15.747 2.163 15.367 2.163 12s.012-3.584.07-4.85c.062-1.366.336-2.633 1.311-3.608.975-.975 2.242-1.249 3.608-1.311C8.416 2.175 8.796 2.163 12 2.163zm0 3.838a6 6 0 100 12 6 6 0 000-12zm0 9.838a3.838 3.838 0 110-7.676 3.838 3.838 0 010 7.676zm6.406-10.845a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/></svg>
        </a>
        <a href="<?= e(get_setting($pdo,'linkedin','#')) ?>" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-600 flex items-center justify-center transition" aria-label="LinkedIn">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.063 2.063 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452z"/></svg>
        </a>
        <a href="<?= e(get_setting($pdo,'youtube','#')) ?>" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-600 flex items-center justify-center transition" aria-label="YouTube">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
        </a>
      </div>
    </div>

    <div>
      <h4 class="font-display font-semibold text-white mb-4">Lidhje të Shpejta</h4>
      <ul class="space-y-2 text-sm">
        <li><a href="<?= url('index.php') ?>"   class="hover:text-white">Ballina</a></li>
        <li><a href="<?= url('about.php') ?>"   class="hover:text-white">Rreth Nesh</a></li>
        <li><a href="<?= url('courses.php') ?>" class="hover:text-white">Kurset</a></li>
        <li><a href="<?= url('blog.php') ?>"    class="hover:text-white">Blog</a></li>
        <li><a href="<?= url('contact.php') ?>" class="hover:text-white">Kontakt</a></li>
        <li><a href="<?= url('register.php') ?>"class="hover:text-white">Regjistrohu</a></li>
      </ul>
    </div>

    <div>
      <h4 class="font-display font-semibold text-white mb-4">Programet</h4>
      <ul class="space-y-2 text-sm">
        <li><a href="<?= url('courses.php') ?>" class="hover:text-white">Logjika e Programimit (8-11)</a></li>
        <li><a href="<?= url('courses.php') ?>" class="hover:text-white">Faqe & Aplikacione Web/Mobile (12-15)</a></li>
        <li><a href="<?= url('courses.php') ?>" class="hover:text-white">Zhvillimi i Aplikacioneve në Web (16-18)</a></li>
      </ul>
    </div>

    <div>
      <h4 class="font-display font-semibold text-white mb-4">Kontakt</h4>
      <ul class="space-y-3 text-sm">
        <li class="flex items-start gap-3">
          <svg class="w-5 h-5 text-brand-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          <span><?= e(get_setting($pdo,'address')) ?></span>
        </li>
        <li class="flex items-start gap-3">
          <svg class="w-5 h-5 text-brand-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2.28a2 2 0 011.94 1.515l.7 2.79a2 2 0 01-.45 1.81l-1.27 1.52a16 16 0 006.59 6.59l1.52-1.27a2 2 0 011.81-.45l2.79.7A2 2 0 0121 18.72V21a2 2 0 01-2 2A18 18 0 013 5z"/></svg>
          <a href="tel:<?= e(get_setting($pdo,'phone')) ?>" class="hover:text-white"><?= e(get_setting($pdo,'phone')) ?></a>
        </li>
        <li class="flex items-start gap-3">
          <svg class="w-5 h-5 text-brand-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          <a href="mailto:<?= e(get_setting($pdo,'email')) ?>" class="hover:text-white"><?= e(get_setting($pdo,'email')) ?></a>
        </li>
      </ul>
    </div>

  </div>

  <div class="max-w-7xl mx-auto px-4 mt-12 pt-6 border-t border-white/10 text-sm flex flex-col md:flex-row items-center justify-between gap-3">
    <p>&copy; <?= date('Y') ?> Shkolla Digjitale Gjilan. Të gjitha të drejtat e rezervuara.</p>
    <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-brand-300">
      <a href="<?= url('privacy.php') ?>" class="hover:text-white">Politika e Privatësisë</a>
      <span class="opacity-50">•</span>
      <span>Ndërtuar me ❤ në Gjilan, Kosovë</span>
    </div>
  </div>
</footer>

<!-- ===== Floating WhatsApp button ===== -->
<?php $wa = get_setting($pdo, 'whatsapp', '38346415300'); ?>
<a href="https://wa.me/<?= e($wa) ?>?text=<?= urlencode('Përshëndetje! Dëshiroj informacion për kurset e Shkollës Digjitale Gjilan.') ?>"
   target="_blank" rel="noopener"
   aria-label="Na shkruani në WhatsApp"
   class="group fixed bottom-5 right-5 z-50 inline-flex items-center gap-3 bg-[#25D366] hover:bg-[#1DA851] text-white rounded-full pl-3 pr-5 py-3 shadow-lg hover:shadow-xl transition-all hover:scale-105">
  <span class="relative flex items-center justify-center w-10 h-10 rounded-full bg-white/15">
    <span class="absolute inset-0 rounded-full animate-pulse-ring"></span>
    <svg class="w-6 h-6 relative" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
    </svg>
  </span>
  <span class="hidden sm:inline font-semibold text-sm whitespace-nowrap">Na shkruaj</span>
</a>

<!-- ===== Mobile sticky "Regjistrohu" CTA ===== -->
<?php if (current_page() !== 'register'): ?>
<a href="<?= url('register.php') ?>"
   aria-label="Regjistrohu tani"
   class="lg:hidden fixed bottom-5 left-5 z-50 inline-flex items-center gap-2 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white rounded-full pl-3 pr-5 py-3 shadow-lg hover:shadow-xl transition-all hover:scale-105">
  <span class="relative flex items-center justify-center w-10 h-10 rounded-full bg-white/15">
    <span class="absolute inset-0 rounded-full animate-pulse-ring"></span>
    <svg class="w-5 h-5 relative" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
  </span>
  <span class="font-semibold text-sm whitespace-nowrap">Regjistrohu</span>
</a>
<?php endif; ?>

<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
