<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Kontakt';
$pageDescription = 'Na kontakto për regjistrime, pyetje ose informacione shtesë.';

$errors  = [];
$success = false;
$old     = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    if ($old['name'] === '')                                $errors['name']    = 'Ju lutem shkruani emrin tuaj.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))  $errors['email']   = 'Email-i nuk është i vlefshëm.';
    if ($old['subject'] === '')                             $errors['subject'] = 'Ju lutem shkruani subjektin.';
    if (mb_strlen($old['message']) < 10)                    $errors['message'] = 'Mesazhi duhet të jetë të paktën 10 karaktere.';

    // reCAPTCHA v3 verification (skipped if keys not configured)
    $captcha = verify_recaptcha($_POST['g-recaptcha-response'] ?? '', get_setting($pdo, 'recaptcha_secret_key'));
    if (!$captcha['ok']) $errors['recaptcha'] = 'Verifikimi i sigurisë dështoi. Provoni përsëri.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$old['name'], $old['email'], $old['phone'], $old['subject'], $old['message']]);
        $success = true;
        $old = array_fill_keys(array_keys($old), '');
    }
}

require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white py-20">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <span class="inline-block bg-white/10 backdrop-blur border border-white/20 text-brand-100 px-4 py-1.5 rounded-full text-sm font-medium mb-6">Kontakt</span>
    <h1 class="font-display text-4xl md:text-5xl font-bold mb-5">Na Kontakto</h1>
    <p class="text-lg text-brand-100/90 max-w-2xl mx-auto">Ke pyetje rreth programeve, regjistrimeve ose dëshiron një vizitë? Jemi këtu për të të ndihmuar.</p>
  </div>
</section>

<section class="py-20 bg-slate-50">
  <div class="max-w-6xl mx-auto px-4 grid lg:grid-cols-5 gap-8">

    <!-- Info -->
    <div class="lg:col-span-2 space-y-4">
      <div class="bg-white p-6 rounded-2xl border border-slate-100">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <h3 class="font-display font-bold text-slate-900 mb-1">Adresa</h3>
        <p class="text-sm text-slate-600 leading-relaxed"><?= e(get_setting($pdo,'address')) ?></p>
      </div>

      <div class="bg-white p-6 rounded-2xl border border-slate-100">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2.28a2 2 0 011.94 1.515l.7 2.79a2 2 0 01-.45 1.81l-1.27 1.52a16 16 0 006.59 6.59l1.52-1.27a2 2 0 011.81-.45l2.79.7A2 2 0 0121 18.72V21a2 2 0 01-2 2A18 18 0 013 5z"/></svg>
        </div>
        <h3 class="font-display font-bold text-slate-900 mb-1">Telefon</h3>
        <a href="tel:<?= e(get_setting($pdo,'phone')) ?>" class="text-sm text-brand-700 hover:underline"><?= e(get_setting($pdo,'phone')) ?></a>
      </div>

      <div class="bg-white p-6 rounded-2xl border border-slate-100">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <h3 class="font-display font-bold text-slate-900 mb-1">Email</h3>
        <a href="mailto:<?= e(get_setting($pdo,'email')) ?>" class="text-sm text-brand-700 hover:underline break-all"><?= e(get_setting($pdo,'email')) ?></a>
      </div>

      <div class="bg-white p-6 rounded-2xl border border-slate-100">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="font-display font-bold text-slate-900 mb-1">Orari</h3>
        <p class="text-sm text-slate-600">Hënë - Premte: 09:00 - 20:00<br>Shtunë - Diel: I mbyllur</p>
      </div>
    </div>

    <!-- Form -->
    <div class="lg:col-span-3">
      <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
        <h2 class="font-display text-2xl font-bold text-slate-900 mb-2">Dërgoni një mesazh</h2>
        <p class="text-slate-600 mb-6">Plotësoni formularin më poshtë dhe ne do ju kontaktojmë sa më shpejt të jetë e mundur.</p>

        <?php if ($success): ?>
          <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-6 flex items-start gap-3">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
              <strong>Faleminderit!</strong> Mesazhi juaj u dërgua me sukses. Do ju kontaktojmë së shpejti.
            </div>
          </div>
        <?php endif; ?>

        <form method="POST" novalidate class="space-y-5">
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Emri i plotë *</label>
              <input type="text" id="name" name="name" value="<?= e($old['name']) ?>"
                class="w-full px-4 py-2.5 border <?= isset($errors['name']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
              <?php if (isset($errors['name'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['name'] ?></p><?php endif; ?>
            </div>
            <div>
              <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email *</label>
              <input type="email" id="email" name="email" value="<?= e($old['email']) ?>"
                class="w-full px-4 py-2.5 border <?= isset($errors['email']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
              <?php if (isset($errors['email'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['email'] ?></p><?php endif; ?>
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">Telefon</label>
              <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>"
                class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
            </div>
            <div>
              <label for="subject" class="block text-sm font-medium text-slate-700 mb-1.5">Subjekti *</label>
              <input type="text" id="subject" name="subject" value="<?= e($old['subject']) ?>"
                class="w-full px-4 py-2.5 border <?= isset($errors['subject']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
              <?php if (isset($errors['subject'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['subject'] ?></p><?php endif; ?>
            </div>
          </div>

          <div>
            <label for="message" class="block text-sm font-medium text-slate-700 mb-1.5">Mesazhi *</label>
            <textarea id="message" name="message" rows="6"
              class="w-full px-4 py-2.5 border <?= isset($errors['message']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition resize-none"><?= e($old['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['message'] ?></p><?php endif; ?>
          </div>

          <input type="hidden" name="g-recaptcha-response" id="recaptcha-token-contact">
          <?php if (isset($errors['recaptcha'])): ?>
            <p class="text-sm text-red-600 bg-red-50 border border-red-200 px-3 py-2 rounded"><?= $errors['recaptcha'] ?></p>
          <?php endif; ?>

          <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold px-7 py-3 rounded-lg transition shadow-md hover:shadow-lg">
            Dërgo Mesazhin
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
          </button>
          <?php if ($siteKey = get_setting($pdo, 'recaptcha_site_key')): ?>
            <p class="text-[10px] text-slate-400 mt-3 leading-relaxed">
              Mbrojtur nga reCAPTCHA — aplikohen
              <a href="https://policies.google.com/privacy" target="_blank" class="underline hover:text-slate-600">Privacy Policy</a> &
              <a href="https://policies.google.com/terms"   target="_blank" class="underline hover:text-slate-600">Terms</a> të Google.
            </p>
          <?php endif; ?>
        </form>

        <?php if ($siteKey = get_setting($pdo, 'recaptcha_site_key')): ?>
          <script src="https://www.google.com/recaptcha/api.js?render=<?= e($siteKey) ?>"></script>
          <script>
          (function() {
            const SITE_KEY = <?= json_encode($siteKey) ?>;
            const form = document.currentScript.closest('div').querySelector('form');
            const tokenInput = document.getElementById('recaptcha-token-contact');
            if (!form || !tokenInput) return;
            form.addEventListener('submit', function(e) {
              if (typeof grecaptcha === 'undefined') return;
              e.preventDefault();
              grecaptcha.ready(function() {
                grecaptcha.execute(SITE_KEY, { action: 'contact' }).then(function(token) {
                  tokenInput.value = token;
                  form.submit();
                });
              });
            });
          })();
          </script>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<!-- Map -->
<?php
$lat  = get_setting($pdo, 'map_lat',  '42.4676953');
$lng  = get_setting($pdo, 'map_lng',  '21.4592802');
$zoom = get_setting($pdo, 'map_zoom', '17');
?>
<section class="bg-white">
  <iframe
    src="https://maps.google.com/maps?q=<?= e($lat) ?>,<?= e($lng) ?>&z=<?= e($zoom) ?>&output=embed"
    class="w-full aspect-[16/6] border-0"
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"
    allowfullscreen
    title="Shkolla Digjitale Gjilan në hartë"></iframe>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
