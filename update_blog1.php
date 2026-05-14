<?php
/**
 * One-time script: update first blog post with bursa story + 3 images.
 * Visit http://localhost/shkolla-digjitale-gjilan/update_blog1.php once,
 * then delete this file.
 */
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET NAMES utf8mb4");

// Add gallery column if it doesn't exist
try {
    $pdo->exec("ALTER TABLE blog_posts ADD COLUMN gallery TEXT NULL AFTER image");
    $colMsg = "Kolona 'gallery' u shtua në tabelën blog_posts.";
} catch (PDOException $e) {
    $colMsg = "Kolona 'gallery' tashmë ekziston.";
}

$title   = 'Shkolla Digjitale në Gjilan shpërndan bursa për nxënësit e talentuar';
$slug    = 'shperndare-bursash-nxenes-talentuar';
$excerpt = 'Pas një muaji trajnimi intensiv në AI dhe programim në shkollat publike të Gjilanit, fillon shpërndarja e bursave për nxënësit më të dalluar.';
$content = <<<TXT
Pas një muaji mësimi intensiv në shkollat publike të qytetit të Gjilanit, ku u zhvilluan trajnime në fushën e Inteligjencës Artificiale dhe programimit, Shkolla Digjitale ka filluar shpërndarjen e bursave për nxënësit që kanë shfaqur talent, përkushtim dhe interes të veçantë gjatë këtij procesi.

Disa nga nxënësit që kanë fituar bursë janë:
* Malta Halili
* Oniks Kurteshi
* Eduard Kërqeli

I përgëzojmë nxënësit për suksesin e tyre dhe i falënderojmë të gjithë pjesëmarrësit për angazhimin dhe motivimin e treguar. Shkolla Digjitale mbetet e përkushtuar në përgatitjen e gjeneratave të reja për të ardhmen digjitale.
TXT;

$image   = 'assets/images/blog1.jfif';
$gallery = 'assets/images/blog1.1.jfif,assets/images/blog1.2.jfif';

$stmt = $pdo->prepare("
    UPDATE blog_posts
       SET title   = :title,
           slug    = :slug,
           excerpt = :excerpt,
           content = :content,
           image   = :image,
           gallery = :gallery,
           category = 'Arritje'
     WHERE id = 1
");
$stmt->execute(compact('title', 'slug', 'excerpt', 'content', 'image', 'gallery'));

$post = $pdo->query("SELECT id, title, slug, image, gallery FROM blog_posts WHERE id = 1")->fetch();
?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Update blog post 1</title>
<style>body{font-family:system-ui;max-width:700px;margin:40px auto;padding:0 20px;color:#0f172a}
.ok{color:#059669;font-weight:600;margin-top:8px}
.box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:18px;margin:14px 0}
.warn{background:#fef3c7;border-left:4px solid #f59e0b;padding:14px;border-radius:6px;margin-top:24px}
code{background:#e2e8f0;padding:2px 6px;border-radius:4px;font-size:.9em}</style></head>
<body>
<h1>✅ Postimi i parë u përditësua</h1>
<p class="ok"><?= e($colMsg) ?></p>

<div class="box">
  <strong>Titulli:</strong> <?= e($post['title']) ?><br>
  <strong>Slug:</strong> <code><?= e($post['slug']) ?></code><br>
  <strong>Imazhi kryesor:</strong> <code><?= e($post['image']) ?></code><br>
  <strong>Galeria:</strong> <code><?= e($post['gallery']) ?></code>
</div>

<p><a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>" style="display:inline-block;background:#4f46e5;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">→ Shih postimin live</a></p>

<div class="warn">
  <strong>Hap tjetër:</strong> fshije fajllin <code>update_blog1.php</code> tani që mbaroi.
</div>
</body></html>
