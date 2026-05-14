<?php
/**
 * One-time script: reduce courses to 3 + use exact text from reference design.
 * Visit http://localhost/shkolla-digjitale-gjilan/update_courses_3.php once,
 * then delete this file.
 */
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET NAMES utf8mb4");

// ─── Course 1 (8-11 vjeç) — "Përmbajtja" text from reference
$pdo->prepare("
    UPDATE courses SET
      age_group  = '8-11 vjeç',
      title      = 'Logjika e Programimit',
      short_desc = 'Mësimi i logjikës dhe koncepteve bazë të programimit'
    WHERE id = 1
")->execute();

// ─── Course 2 (12-15 vjeç) — merged web + mobile, exact reference text
$pdo->prepare("
    UPDATE courses SET
      age_group  = '12-15 vjeç',
      title      = 'Faqe & Aplikacione Web/Mobile',
      short_desc = 'Bazat e zhvillimit të aplikacioneve në web dhe mobile',
      description = 'Nxënësit ndërtojnë faqet e tyre të vërteta të internetit dhe aplikacione celulare të thjeshta. Mësojnë HTML, CSS dhe JavaScript, duke krijuar projekte reale që mund t''i ndajnë me familjen.',
      technologies = 'HTML, CSS, JavaScript'
    WHERE id = 2
")->execute();

// ─── Course 3 (14-16) — deactivated, merged into course 2
$pdo->prepare("UPDATE courses SET active = 0 WHERE id = 3")->execute();

// ─── Course 4 (16-18 vjeç) — exact reference text
$pdo->prepare("
    UPDATE courses SET
      age_group  = '16-18 vjeç',
      title      = 'Zhvillimi i Aplikacioneve në Web',
      short_desc = 'Zhvillimi i Aplikacioneve në Web',
      active     = 1
    WHERE id = 4
")->execute();

$rows = $pdo->query("SELECT id, age_group, title, short_desc, active FROM courses ORDER BY display_order")->fetchAll();
?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Update courses → 3</title>
<style>body{font-family:system-ui;max-width:760px;margin:40px auto;padding:0 20px;color:#0f172a}
.ok{color:#059669;font-weight:600}
table{width:100%;border-collapse:collapse;margin:16px 0}
th,td{padding:8px;border-bottom:1px solid #ddd;text-align:left;vertical-align:top}
tr.off{opacity:.5;background:#fef2f2}
.warn{background:#fef3c7;border-left:4px solid #f59e0b;padding:14px;border-radius:6px;margin-top:24px}
code{background:#e2e8f0;padding:2px 6px;border-radius:4px}</style></head>
<body>
<h1 class="ok">✅ Kurset u përditësuan</h1>
<p>Tani shfaqen <strong>3 kartela</strong> me tekstin sipas referencës.</p>
<table>
  <tr><th>ID</th><th>Mosha</th><th>Titulli / Përmbajtja</th><th>Status</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr class="<?= $r['active'] ? '' : 'off' ?>">
      <td><?= (int)$r['id'] ?></td>
      <td><strong><?= e($r['age_group']) ?></strong></td>
      <td><?= e($r['short_desc']) ?></td>
      <td><?= $r['active'] ? 'Aktiv' : 'Çaktivizuar' ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<div class="warn">
  <strong>Hap tjetër:</strong> fshije fajllin <code>update_courses_3.php</code>. Pastaj hard refresh në faqen kryesore.
</div>
<p><a href="index.php">← Ballina</a> · <a href="courses.php">Kurset →</a></p>
</body></html>
