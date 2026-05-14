<?php
require_once __DIR__ . '/config/db.php';
$pageTitle       = 'Politika e Privatësisë';
$pageDescription = 'Si i mbledhim, përdorim dhe mbrojmë të dhënat personale të nxënësve dhe prindërve në Shkollën Digjitale Gjilan.';
$updatedAt       = '11 Maj 2026'; // Data e fundit e përditësimit
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white py-20">
  <div class="max-w-4xl mx-auto px-4 text-center">
    <span class="inline-block bg-white/10 backdrop-blur border border-white/20 text-brand-100 px-4 py-1.5 rounded-full text-sm font-medium mb-6">Dokumentet Ligjore</span>
    <h1 class="font-display text-4xl md:text-5xl font-bold mb-4">Politika e Privatësisë</h1>
    <p class="text-brand-100/90">Përditësuar së fundi më <?= e($updatedAt) ?></p>
  </div>
</section>

<section class="py-16 bg-white">
  <article class="max-w-3xl mx-auto px-4 prose prose-slate prose-lg max-w-none">

    <p class="lead text-slate-600 leading-relaxed text-lg">
      Shkolla Digjitale Gjilan e respekton privatësinë tuaj dhe është e përkushtuar të mbrojë të dhënat personale të nxënësve, prindërve dhe çdo vizitori të faqes sonë. Kjo politikë shpjegon se cilat të dhëna mbledhim, pse i mbledhim, dhe çfarë të drejtash keni mbi to, në përputhje me Ligjin Nr. 06/L-082 për Mbrojtjen e të Dhënave Personale të Republikës së Kosovës.
    </p>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">1. Kush jemi (Kontrolluesi i të dhënave)</h2>
    <p>Kontrollues i të dhënave personale që ju jepni përmes kësaj faqeje është:</p>
    <ul>
      <li><strong>Shkolla Digjitale Gjilan</strong></li>
      <li>Adresa: <?= e(get_setting($pdo,'address')) ?></li>
      <li>Telefon: <a href="tel:<?= e(get_setting($pdo,'phone')) ?>" class="text-brand-700"><?= e(get_setting($pdo,'phone')) ?></a></li>
      <li>Email: <a href="mailto:<?= e(get_setting($pdo,'email')) ?>" class="text-brand-700"><?= e(get_setting($pdo,'email')) ?></a></li>
    </ul>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">2. Çfarë të dhënash mbledhim</h2>

    <h3 class="font-display text-lg font-semibold text-slate-900 mt-6 mb-2">Përmes formularit të regjistrimit</h3>
    <ul>
      <li>Emri i plotë i nxënësit</li>
      <li>Mosha e nxënësit</li>
      <li>Emri i prindit ose kujdestarit ligjor</li>
      <li>Adresa e-mail e prindit</li>
      <li>Numri i telefonit</li>
      <li>Kursi i zgjedhur dhe pyetjet shtesë (opsionale)</li>
    </ul>

    <h3 class="font-display text-lg font-semibold text-slate-900 mt-6 mb-2">Përmes formularit të kontaktit</h3>
    <ul>
      <li>Emri i plotë</li>
      <li>Email-i dhe telefoni (opsional)</li>
      <li>Subjekti dhe përmbajtja e mesazhit</li>
    </ul>

    <h3 class="font-display text-lg font-semibold text-slate-900 mt-6 mb-2">Të dhëna teknike automatike</h3>
    <ul>
      <li>Adresa IP, lloji i shfletuesit, sistemi operativ</li>
      <li>Faqet që vizitoni dhe kohëzgjatja</li>
      <li>Cookies funksionale (më shumë në seksionin 10)</li>
    </ul>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">3. Pse i përdorim këto të dhëna</h2>
    <ul>
      <li>Për të procesuar regjistrimet dhe kontaktuar me prindërit për konfirmim orari, pagese dhe detaje organizative</li>
      <li>Për të ofruar shërbimet arsimore (mësim, certifikim, komunikim ditor)</li>
      <li>Për t'iu përgjigjur pyetjeve dhe kërkesave që na drejtoni</li>
      <li>Për të përmirësuar përmbajtjen dhe përvojën e faqes sonë</li>
      <li>Për të mbrojtur faqen nga abuzimet automatike (bota, spam)</li>
    </ul>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">4. Bazat ligjore për përpunim</h2>
    <p>Përpunojmë të dhënat tuaja personale bazuar në:</p>
    <ul>
      <li><strong>Pëlqimi juaj</strong> — i shprehur kur plotësoni formularët në faqe</li>
      <li><strong>Përmbushja e kontratës</strong> — për nxënësit e regjistruar formalisht</li>
      <li><strong>Detyrimet ligjore</strong> — për regjistrimet kontabël kur është e aplikueshme</li>
      <li><strong>Interesi i ligjshëm</strong> — për sigurinë e faqes dhe parandalimin e abuzimeve</li>
    </ul>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">5. Sa kohë i ruajmë të dhënat</h2>
    <ul>
      <li><strong>Të dhënat e regjistrimit</strong> — për kohëzgjatjen e marrëdhënies arsimore + 3 vjet (për qëllime arkivimi dhe verifikimi të certifikatave)</li>
      <li><strong>Mesazhet e kontaktit</strong> — deri 12 muaj nga marrja</li>
      <li><strong>Të dhënat teknike (logs)</strong> — maksimum 6 muaj</li>
      <li><strong>Foto dhe materiale</strong> — vetëm me pëlqim të shkruar të prindit; mund të hiqen me kërkesë në çdo kohë</li>
    </ul>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">6. Me kë i ndajmë të dhënat</h2>
    <p>Të dhënat tuaja personale <strong>nuk i shesim asnjëherë</strong> palëve të treta. Mund t'i ndajmë vetëm me:</p>
    <ul>
      <li>Stafin tonë arsimor dhe administrativ (vetëm sa është e nevojshme)</li>
      <li>Ofruesit e shërbimeve teknike që na ndihmojnë në operimin e faqes (p.sh. hosting, Google reCAPTCHA për mbrojtje nga spam)</li>
      <li>Autoritetet kompetente kur kërkohet me ligj</li>
    </ul>
    <p>Të gjithë ofruesit e shërbimeve janë të detyruar të respektojnë konfidencialitetin sipas standardeve të GDPR-së dhe ligjit kosovar.</p>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">7. Të dhënat e fëmijëve</h2>
    <div class="bg-amber-50 border-l-4 border-amber-400 p-4 rounded my-4">
      <p class="text-amber-900 mb-0"><strong>Shënim i rëndësishëm:</strong> Pasi shërbimi ynë drejtohet kryesisht fëmijëve dhe të rinjve (8-18 vjeç), të dhënat e tyre mblidhen <strong>vetëm me pëlqimin e prindit ose kujdestarit ligjor</strong>.</p>
    </div>
    <p>Ne nuk publikojmë emrin, foton ose punën e fëmijës pa miratimin paraprak të prindit. Prindi mund të tërheqë pëlqimin në çdo kohë.</p>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">8. Të drejtat tuaja</h2>
    <p>Sipas Ligjit Nr. 06/L-082, ju keni të drejtën të:</p>
    <ul>
      <li><strong>Qaseni</strong> në të dhënat tuaja personale që mbajmë</li>
      <li><strong>Korrigjoni</strong> të dhënat e pasakta ose të paplota</li>
      <li><strong>Fshini</strong> të dhënat tuaja ("e drejta për t'u harruar")</li>
      <li><strong>Kufizoni</strong> ose <strong>kundërshtoni</strong> përpunimin</li>
      <li><strong>Transferoni</strong> të dhënat tuaja te një kontrollues tjetër</li>
      <li><strong>Tërhiqni pëlqimin</strong> në çdo kohë</li>
      <li>Të paraqisni <strong>ankesë</strong> tek <a href="https://amdp.rks-gov.net/" target="_blank" rel="noopener" class="text-brand-700">Agjencia për Mbrojtjen e të Dhënave Personale të Kosovës</a></li>
    </ul>
    <p>Për të ushtruar këto të drejta, na kontaktoni në <a href="mailto:<?= e(get_setting($pdo,'email')) ?>" class="text-brand-700"><?= e(get_setting($pdo,'email')) ?></a>. Përgjigjemi brenda 30 ditëve.</p>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">9. Cookies dhe teknologji të ngjashme</h2>
    <p>Faqja jonë përdor cookies të kufizuara:</p>
    <ul>
      <li><strong>Cookies funksionale</strong> — për të mbajtur preferencat tuaja (p.sh. menu mobile)</li>
      <li><strong>Google reCAPTCHA</strong> — për të mbrojtur format nga spam (kur është aktiv)</li>
      <li><strong>Google Maps embed</strong> — për të treguar lokacionin tonë në faqen e kontaktit</li>
    </ul>
    <p>Ju mund të çaktivizoni cookies nga cilësimet e shfletuesit, por disa funksionalitete mund të ndikohen.</p>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">10. Siguria e të dhënave</h2>
    <p>Ne aplikojmë masa teknike dhe organizative të arsyeshme për të mbrojtur të dhënat tuaja, përfshirë:</p>
    <ul>
      <li>Lidhje të enkriptuar (HTTPS) në komunikimet ndërmjet shfletuesit dhe serverit</li>
      <li>Akses i kufizuar vetëm për stafin e autorizuar</li>
      <li>Fjalëkalime të forta dhe ruajtje e siguruar e bazës së të dhënave</li>
      <li>Mbrojtje nga bota dhe abuzime automatike</li>
    </ul>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">11. Ndryshime në këtë politikë</h2>
    <p>Mund ta përditësojmë këtë politikë herë pas here. Versioni i fundit gjithmonë publikohet në këtë faqe me datën e përditësimit në krye. Për ndryshime të rëndësishme, do t'ju njoftojmë me email kur është e mundur.</p>

    <h2 class="font-display text-2xl font-bold text-slate-900 mt-10 mb-4">12. Na kontaktoni</h2>
    <p>Për çdo pyetje rreth privatësisë ose mënyrës si i përdorim të dhënat tuaja, na shkruani:</p>
    <div class="bg-brand-50 border border-brand-100 rounded-2xl p-6 not-prose">
      <p class="mb-2"><strong>Shkolla Digjitale Gjilan</strong></p>
      <p class="text-sm text-slate-600 mb-1"><?= e(get_setting($pdo,'address')) ?></p>
      <p class="text-sm text-slate-600 mb-1">Telefon: <a href="tel:<?= e(get_setting($pdo,'phone')) ?>" class="text-brand-700"><?= e(get_setting($pdo,'phone')) ?></a></p>
      <p class="text-sm text-slate-600">Email: <a href="mailto:<?= e(get_setting($pdo,'email')) ?>" class="text-brand-700"><?= e(get_setting($pdo,'email')) ?></a></p>
    </div>

  </article>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
