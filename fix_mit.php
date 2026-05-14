<?php
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET NAMES utf8mb4");

$pdo->prepare("
    UPDATE courses SET
      description = 'Nxënësit ndërtojnë faqet e tyre të vërteta të internetit dhe aplikacione celulare të thjeshta. Mësojnë HTML, CSS dhe JavaScript, duke krijuar projekte reale që mund t''i ndajnë me familjen.'
    WHERE id = 2
")->execute();

$row = $pdo->query("SELECT id, technologies, description FROM courses WHERE id=2")->fetch();
?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Fix MIT</title>
<style>body{font-family:system-ui;max-width:700px;margin:40px auto;padding:0 20px}</style></head>
<body>
<h1 style="color:#059669">✅ "MIT App Inventor" u hoq</h1>
<p><strong>Tech:</strong> <?= e($row['technologies']) ?></p>
<p><strong>Përshkrimi:</strong> <?= e($row['description']) ?></p>
<p style="background:#fef3c7;border-left:4px solid #f59e0b;padding:14px;border-radius:6px">
<strong>Hap tjetër:</strong> fshije <code>fix_mit.php</code> dhe bëj hard refresh në <a href="courses.php">/courses.php</a>.
</p>
</body></html>
