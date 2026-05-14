<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Regjistrohu';
$pageDescription = 'Regjistro fëmijën tënd në Shkollën Digjitale Gjilan.';

$courses = $pdo->query('SELECT * FROM courses WHERE active = 1 ORDER BY display_order ASC')->fetchAll();

$errors  = [];
$success = false;
$old     = [
    'student_name'   => '',
    'parent_name'    => '',
    'student_age'    => '',
    'email'          => '',
    'phone'          => '',
    'course_id'      => $_GET['course'] ?? '',
    'preferred_mode' => 'fizik',
    'message'        => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
    }

    if ($old['student_name'] === '')                                       $errors['student_name'] = 'Shkruani emrin e nxënësit.';
    if ($old['parent_name'] === '')                                        $errors['parent_name']  = 'Shkruani emrin e prindit.';
    if (!ctype_digit($old['student_age']) || $old['student_age'] < 6 || $old['student_age'] > 25) $errors['student_age']  = 'Mosha duhet të jetë mes 6-25 vjeç.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))                 $errors['email']        = 'Email-i nuk është i vlefshëm.';
    if (mb_strlen($old['phone']) < 6)                                      $errors['phone']        = 'Numri i telefonit nuk është i vlefshëm.';
    if ($old['course_id'] === '' || !ctype_digit($old['course_id']))       $errors['course_id']    = 'Ju lutem zgjidhni një kurs.';

    // reCAPTCHA v3 verification (skipped if keys not configured)
    $captcha = verify_recaptcha($_POST['g-recaptcha-response'] ?? '', get_setting($pdo, 'recaptcha_secret_key'));
    if (!$captcha['ok']) $errors['recaptcha'] = 'Verifikimi i sigurisë dështoi. Provoni përsëri.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO registrations (student_name, parent_name, student_age, email, phone, course_id, preferred_mode, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $old['student_name'], $old['parent_name'], (int)$old['student_age'],
            $old['email'], $old['phone'], (int)$old['course_id'],
            $old['preferred_mode'], $old['message']
        ]);
        $success = true;
        $old = array_fill_keys(array_keys($old), '');
        $old['preferred_mode'] = 'fizik';
    }
}

require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <span class="inline-block bg-white/10 backdrop-blur border border-white/20 text-brand-100 px-4 py-1.5 rounded-full text-sm font-medium mb-6">Regjistrime të Hapura</span>
    <h1 class="font-display text-4xl md:text-5xl font-bold mb-4">Regjistro fëmijën tënd</h1>
    <p class="text-lg text-brand-100/90 max-w-2xl mx-auto">Plotëso formularin më poshtë dhe ne do të të kontaktojmë brenda 48 orëve për të konfirmuar regjistrimin.</p>
  </div>
</section>

<section class="py-16 bg-slate-50">
  <div class="max-w-3xl mx-auto px-4">

    <?php if ($success): ?>
      <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-5 rounded-2xl mb-8 flex items-start gap-4">
        <svg class="w-7 h-7 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
          <h3 class="font-display font-bold text-lg mb-1">Regjistrimi u dërgua me sukses!</h3>
          <p>Faleminderit për besimin. Stafi ynë do ju kontaktojë brenda 48 orëve për të konfirmuar detajet dhe orarin.</p>
        </div>
      </div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">

      <!-- Progress strip -->
      <div class="flex items-center gap-2 mb-8 text-sm">
        <div class="flex items-center gap-2 text-brand-700 font-semibold">
          <span class="w-7 h-7 rounded-full bg-brand-600 text-white flex items-center justify-center text-xs">1</span>
          Të dhënat
        </div>
        <div class="flex-1 h-px bg-slate-200"></div>
        <div class="flex items-center gap-2 text-slate-400">
          <span class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-xs">2</span>
          Konfirmim
        </div>
        <div class="flex-1 h-px bg-slate-200"></div>
        <div class="flex items-center gap-2 text-slate-400">
          <span class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-xs">3</span>
          Fillim
        </div>
      </div>

      <form method="POST" novalidate class="space-y-6">

        <fieldset>
          <legend class="font-display font-bold text-lg text-slate-900 mb-4">Të dhënat e nxënësit</legend>
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label for="student_name" class="block text-sm font-medium text-slate-700 mb-1.5">Emri i nxënësit *</label>
              <input type="text" id="student_name" name="student_name" value="<?= e($old['student_name']) ?>"
                class="w-full px-4 py-2.5 border <?= isset($errors['student_name']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
              <?php if (isset($errors['student_name'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['student_name'] ?></p><?php endif; ?>
            </div>
            <div>
              <label for="student_age" class="block text-sm font-medium text-slate-700 mb-1.5">Mosha *</label>
              <input type="number" id="student_age" name="student_age" min="6" max="25" value="<?= e($old['student_age']) ?>"
                class="w-full px-4 py-2.5 border <?= isset($errors['student_age']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
              <?php if (isset($errors['student_age'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['student_age'] ?></p><?php endif; ?>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend class="font-display font-bold text-lg text-slate-900 mb-4">Të dhënat e prindit / kujdestarit</legend>
          <div class="space-y-5">
            <div>
              <label for="parent_name" class="block text-sm font-medium text-slate-700 mb-1.5">Emri i plotë *</label>
              <input type="text" id="parent_name" name="parent_name" value="<?= e($old['parent_name']) ?>"
                class="w-full px-4 py-2.5 border <?= isset($errors['parent_name']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
              <?php if (isset($errors['parent_name'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['parent_name'] ?></p><?php endif; ?>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
              <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email *</label>
                <input type="email" id="email" name="email" value="<?= e($old['email']) ?>"
                  class="w-full px-4 py-2.5 border <?= isset($errors['email']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                <?php if (isset($errors['email'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['email'] ?></p><?php endif; ?>
              </div>
              <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">Telefon *</label>
                <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="+383 4_ ___ ___"
                  class="w-full px-4 py-2.5 border <?= isset($errors['phone']) ? 'border-red-400' : 'border-slate-200' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                <?php if (isset($errors['phone'])): ?><p class="text-xs text-red-600 mt-1"><?= $errors['phone'] ?></p><?php endif; ?>
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend class="font-display font-bold text-lg text-slate-900 mb-4">Zgjidh kursin</legend>
          <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mb-4 flex items-start gap-3 text-sm">
            <svg class="w-5 h-5 text-amber-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="text-amber-900">
              <strong>Ofertë familjare:</strong> çmimi është <strong>€40/muaj</strong> për një fëmijë, ose <strong>€35/muaj për secilin</strong> nëse regjistroni dy fëmijë.
            </div>
          </div>
          <div class="grid sm:grid-cols-2 gap-3">
            <?php foreach ($courses as $c):
              $checked = (string)$old['course_id'] === (string)$c['id'];
            ?>
              <label class="relative cursor-pointer">
                <input type="radio" name="course_id" value="<?= (int)$c['id'] ?>" <?= $checked ? 'checked' : '' ?> class="peer sr-only">
                <div class="p-4 border-2 rounded-xl transition <?= $checked ? 'border-brand-600 bg-brand-50' : 'border-slate-200 hover:border-brand-300' ?> peer-checked:border-brand-600 peer-checked:bg-brand-50">
                  <div class="flex items-start justify-between mb-1">
                    <span class="font-display font-bold text-slate-900 text-sm"><?= e($c['title']) ?></span>
                    <span class="text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full"><?= e($c['age_group']) ?></span>
                  </div>
                  <div class="text-xs text-slate-500"><?= e($c['duration']) ?> • <?= e($c['price']) ?></div>
                </div>
              </label>
            <?php endforeach; ?>
          </div>
          <?php if (isset($errors['course_id'])): ?><p class="text-xs text-red-600 mt-2"><?= $errors['course_id'] ?></p><?php endif; ?>
        </fieldset>

        <input type="hidden" name="preferred_mode" value="fizik">

        <div>
          <label for="message" class="block text-sm font-medium text-slate-700 mb-1.5">Pyetje ose komente shtesë</label>
          <textarea id="message" name="message" rows="4" placeholder="Diçka që duhet të dimë?"
            class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition resize-none"><?= e($old['message']) ?></textarea>
        </div>

        <input type="hidden" name="g-recaptcha-response" id="recaptcha-token-register">
        <?php if (isset($errors['recaptcha'])): ?>
          <p class="text-sm text-red-600 bg-red-50 border border-red-200 px-3 py-2 rounded"><?= $errors['recaptcha'] ?></p>
        <?php endif; ?>

        <div class="pt-2">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold px-7 py-3.5 rounded-lg transition shadow-md hover:shadow-lg">
            Dërgo Regjistrimin
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
          </button>
          <p class="text-xs text-slate-500 mt-3 text-center">
            Duke u regjistruar, pranoni
            <a href="<?= url('privacy.php') ?>" target="_blank" class="text-brand-700 underline hover:text-brand-900">Politikën e Privatësisë</a>.
            Të dhënat tuaja janë të sigurta dhe nuk ndahen me palë të treta.
          </p>
          <?php if ($siteKey = get_setting($pdo, 'recaptcha_site_key')): ?>
            <p class="text-[10px] text-slate-400 mt-2 text-center leading-relaxed">
              Mbrojtur nga reCAPTCHA — aplikohen
              <a href="https://policies.google.com/privacy" target="_blank" class="underline hover:text-slate-600">Privacy Policy</a> &
              <a href="https://policies.google.com/terms"   target="_blank" class="underline hover:text-slate-600">Terms</a> të Google.
            </p>
          <?php endif; ?>
        </div>
      </form>

      <?php if ($siteKey = get_setting($pdo, 'recaptcha_site_key')): ?>
        <script src="https://www.google.com/recaptcha/api.js?render=<?= e($siteKey) ?>"></script>
        <script>
        (function() {
          const SITE_KEY = <?= json_encode($siteKey) ?>;
          const form = document.currentScript.closest('div').querySelector('form');
          const tokenInput = document.getElementById('recaptcha-token-register');
          if (!form || !tokenInput) return;
          form.addEventListener('submit', function(e) {
            if (typeof grecaptcha === 'undefined') return;
            e.preventDefault();
            grecaptcha.ready(function() {
              grecaptcha.execute(SITE_KEY, { action: 'register' }).then(function(token) {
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
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
