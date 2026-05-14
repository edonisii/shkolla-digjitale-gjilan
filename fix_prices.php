<?php
/**
 * One-time script: fix mojibake prices and apply the €40/€35 family pricing.
 * Visit http://localhost/shkolla-digjitale-gjilan/fix_prices.php once,
 * then delete this file.
 */
require_once __DIR__ . '/config/db.php';

$pdo->exec("SET NAMES utf8mb4");

$pdo->exec("UPDATE courses SET price = '€40/muaj'");

$stmt = $pdo->prepare("
  INSERT INTO site_settings (setting_key, setting_value)
  VALUES (:k, :v)
  ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
");

foreach ([
  'price_default'         => '€40/muaj',
  'price_family_discount' => '€35/fëmijë',
  'price_discount_note'   => 'Nëse regjistrohen dy fëmijë, çmimi është €35/muaj për secilin fëmijë.',
] as $k => $v) {
    $stmt->execute([':k' => $k, ':v' => $v]);
}

// Sanity check
$rows = $pdo->query("SELECT id, title, price FROM courses ORDER BY id")->fetchAll();

?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Fix prices</title>
<style>body{font-family:system-ui;max-width:600px;margin:40px auto;padding:0 20px}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:8px;border-bottom:1px solid #ddd;text-align:left}
.ok{color:#059669;font-weight:600}</style></head>
<body>
<h1>✅ Çmimet u përditësuan</h1>
<p class="ok">Të gjitha kurset janë në €40/muaj. Oferta familjare €35/fëmijë u ruajt në site_settings.</p>
<table>
  <tr><th>ID</th><th>Kursi</th><th>Çmimi</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= (int)$r['id'] ?></td><td><?= e($r['title']) ?></td><td><strong><?= e($r['price']) ?></strong></td></tr>
  <?php endforeach; ?>
</table>
<p style="margin-top:30px;padding:14px;background:#fef3c7;border-left:4px solid #f59e0b;border-radius:6px">
  <strong>Hap tjetër:</strong> fshije fajllin <code>fix_prices.php</code> tani që mbaroi.
</p>
<p><a href="index.php">← Kthehu te faqja kryesore</a></p>
</body></html>
