<?php
/**
 * One-time script: replace placeholder testimonials with real Google Maps reviews.
 * Visit http://localhost/shkolla-digjitale-gjilan/update_testimonials.php once,
 * then delete this file.
 */
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET NAMES utf8mb4");

$reviews = [
  [
    'name'    => 'Prind në Gjilan',
    'role'    => 'Komentues në Google Maps ★★★★★',
    'content' => 'Shkolla Digjitale në Gjilan është një ndër institucionet më të mira për edukim teknologjik dhe profesional. Trajnimet janë shumë praktike, të përditësuara me teknologjitë më të reja dhe të përshtatura për çdo grupmoshë. E rekomandoj fuqishëm për këdo që dëshiron të ndërtojë një të ardhme të sigurt në fushën e teknologjisë.',
  ],
  [
    'name'    => 'Komentues',
    'role'    => 'Komentues në Google Maps ★★★★★',
    'content' => 'Ambient modern mësimor, i pajisur me teknologjinë më të fundit. Stafi është jashtëzakonisht i përkushtuar, profesional dhe gjithmonë i gatshëm për të ndihmuar. Nëse dikush dëshiron të ndërtojë një të ardhme të suksesshme në fushën e IT-së, Shkolla Digjitale Gjilan është zgjedhje e shkëlqyer.',
  ],
  [
    'name'    => 'Familjar',
    'role'    => 'Komentues në Google Maps ★★★★★',
    'content' => 'Një institucion arsimor modern që ofron mësim cilësor në fushën e teknologjisë dhe programimit. Përkushtimi i stafit dhe atmosfera motivuese e bëjnë këtë shkollë një zgjedhje shumë të mirë për të rinjtë që duan të mësojnë dhe të avancojnë në botën digjitale.',
  ],
  [
    'name'    => 'Prind nxënësi',
    'role'    => 'Komentues në Google Maps ★★★★★',
    'content' => 'Qendër moderne edukimi që u ofron nxënësve mundësi të mësojnë teknologjinë dhe programimin. Përmes metodave bashkëkohore dhe punës praktike, nxënësit zhvillojnë kreativitetin, mendimin kritik dhe aftësitë për zgjidhjen e problemeve.',
  ],
  [
    'name'    => 'Komentuese',
    'role'    => 'Komentuese në Google Maps ★★★★★',
    'content' => 'Një vend i shkëlqyer për të rinjtë që duan të mësojnë programim. Mësimdhënësit janë profesionalë dhe shumë të përkushtuar, ndërsa ambienti është motivues. Një përvojë shumë pozitive që do ta rekomandoja për çdo nxënës.',
  ],
  [
    'name'    => 'Prind në Gjilan',
    'role'    => 'Komentues në Google Maps ★★★★★',
    'content' => 'Një nga institucionet më inovative për mësimin e teknologjisë dhe programimit për fëmijë dhe të rinj. Stafi është profesional dhe i përkushtuar, duke i ndihmuar nxënësit të zhvillojnë aftësitë e tyre digjitale dhe logjikën e të menduarit.',
  ],
];

$pdo->exec("DELETE FROM testimonials");
// Reset auto-increment (optional, keeps IDs tidy)
$pdo->exec("ALTER TABLE testimonials AUTO_INCREMENT = 1");

$stmt = $pdo->prepare("
    INSERT INTO testimonials (name, role, content, display_order)
    VALUES (:name, :role, :content, :display_order)
");

foreach ($reviews as $i => $r) {
    $stmt->execute([
        ':name'          => $r['name'],
        ':role'          => $r['role'],
        ':content'       => $r['content'],
        ':display_order' => $i + 1,
    ]);
}

$rows = $pdo->query("SELECT * FROM testimonials ORDER BY display_order")->fetchAll();
?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Testimonials updated</title>
<style>body{font-family:system-ui;max-width:760px;margin:40px auto;padding:0 20px;color:#0f172a}
.ok{color:#059669;font-weight:600}
.card{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;margin:10px 0}
.role{color:#4f46e5;font-size:.85em;margin-bottom:6px}
.warn{background:#fef3c7;border-left:4px solid #f59e0b;padding:14px;border-radius:6px;margin-top:24px}
code{background:#e2e8f0;padding:2px 6px;border-radius:4px}</style></head>
<body>
<h1 class="ok">✅ U vendosën <?= count($rows) ?> review-t e vërteta nga Google Maps</h1>
<?php foreach ($rows as $r): ?>
  <div class="card">
    <strong><?= e($r['name']) ?></strong>
    <div class="role"><?= e($r['role']) ?></div>
    <div>"<?= e($r['content']) ?>"</div>
  </div>
<?php endforeach; ?>
<div class="warn">
  <strong>Hap tjetër:</strong> fshije <code>update_testimonials.php</code>, pastaj hard refresh në <a href="index.php#testimonials">faqen kryesore</a>.
</div>
</body></html>
