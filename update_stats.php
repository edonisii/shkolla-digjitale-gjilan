<?php
/**
 * One-time: replace stats with the 4 new ones (privacy-friendly).
 * Visit once, then delete.
 */
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET NAMES utf8mb4");

$pdo->exec("DELETE FROM stats");
$pdo->exec("ALTER TABLE stats AUTO_INCREMENT = 1");

$newStats = [
    ['value' => '100%',        'label' => 'Sukses në Diplomim',           'icon' => 'trophy',    'display_order' => 1],
    ['value' => '8-18',        'label' => 'Vjeç • Mosha e Pranueshme',    'icon' => 'users',     'display_order' => 2],
    ['value' => 'Çdo muaj',    'label' => 'Grupe të Reja',                'icon' => 'calendar',  'display_order' => 3],
    ['value' => 'Certifikatë', 'label' => 'Për Çdo Nxënës',               'icon' => 'award',     'display_order' => 4],
];

$stmt = $pdo->prepare("
    INSERT INTO stats (value, label, icon, display_order)
    VALUES (:value, :label, :icon, :display_order)
");
foreach ($newStats as $s) {
    $stmt->execute([
        ':value'         => $s['value'],
        ':label'         => $s['label'],
        ':icon'          => $s['icon'],
        ':display_order' => $s['display_order'],
    ]);
}

$rows = $pdo->query("SELECT * FROM stats ORDER BY display_order")->fetchAll();
?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Stats updated</title>
<style>body{font-family:system-ui;max-width:700px;margin:40px auto;padding:0 20px}
.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin:20px 0}
.tile{background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px;text-align:center}
.val{font-size:1.8em;font-weight:bold;color:#4f46e5}
.lbl{font-size:.85em;color:#64748b;margin-top:6px}
.warn{background:#fef3c7;border-left:4px solid #f59e0b;padding:14px;border-radius:6px}
code{background:#e2e8f0;padding:2px 6px;border-radius:4px}</style></head>
<body>
<h1 style="color:#059669">✅ Stats-et u përditësuan</h1>
<div class="grid">
  <?php foreach ($rows as $r): ?>
    <div class="tile">
      <div class="val"><?= e($r['value']) ?></div>
      <div class="lbl"><?= e($r['label']) ?></div>
    </div>
  <?php endforeach; ?>
</div>
<div class="warn"><strong>Hap tjetër:</strong> fshije <code>update_stats.php</code> dhe hard refresh.</div>
</body></html>
