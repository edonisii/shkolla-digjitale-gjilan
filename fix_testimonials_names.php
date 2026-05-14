<?php
/**
 * One-time: unify all testimonial names to "Komentues" with role "Google Maps ★★★★★".
 * Visit once, then delete.
 */
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET NAMES utf8mb4");

$pdo->exec("UPDATE testimonials SET name = 'Komentues', role = 'Google Maps ★★★★★'");

$rows = $pdo->query("SELECT id, name, role FROM testimonials ORDER BY display_order")->fetchAll();
?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Fix names</title>
<style>body{font-family:system-ui;max-width:600px;margin:40px auto;padding:0 20px}
table{width:100%;border-collapse:collapse}th,td{padding:8px;border-bottom:1px solid #ddd;text-align:left}
.warn{background:#fef3c7;border-left:4px solid #f59e0b;padding:14px;border-radius:6px;margin-top:24px}
code{background:#e2e8f0;padding:2px 6px;border-radius:4px}</style></head>
<body>
<h1 style="color:#059669">✅ U unifikuan emrat</h1>
<table>
  <tr><th>ID</th><th>Name</th><th>Role</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= (int)$r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['role']) ?></td></tr>
  <?php endforeach; ?>
</table>
<div class="warn"><strong>Hap tjetër:</strong> fshije <code>fix_testimonials_names.php</code> + hard refresh.</div>
</body></html>
