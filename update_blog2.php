<?php
/**
 * One-time script: update second blog post (Engjëll Kurteshi).
 * Visit http://localhost/shkolla-digjitale-gjilan/update_blog2.php once,
 * then delete this file.
 */
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET NAMES utf8mb4");

$title   = 'Nga nxënës në zhvillues web — historia e Engjëll Kurteshit';
$slug    = 'engjell-kurteshi-zhvillues-web';
$excerpt = 'Engjëll Kurteshi ka përfunduar me sukses 2 vite trajnim në Shkollën Digjitale dhe sot është një zhvillues i ri web me një portofolio profesionale në React JS.';
$content = <<<TXT
Engjëll Kurteshi ka përfunduar me sukses 2 vite trajnim në Shkollën Digjitale, duke ndërtuar njohuri të forta në programim dhe zhvillim web.

Projekti i tij final — një portofolio moderne e ndërtuar me React JS — është dëshmi e aftësive praktike, kreativitetit dhe përgatitjes për tregun e punës.

Në Shkollën Digjitale, ne nuk mësojmë vetëm teori — ne ndërtojmë profesionistë të së ardhmes.

Urime Engjëll, suksese në hapat e radhës!
TXT;

$image    = 'assets/images/blog2.jfif';
$category = 'Histori Suksesi';

$stmt = $pdo->prepare("
    UPDATE blog_posts
       SET title    = :title,
           slug     = :slug,
           excerpt  = :excerpt,
           content  = :content,
           image    = :image,
           gallery  = NULL,
           category = :category
     WHERE id = 2
");
$stmt->execute(compact('title', 'slug', 'excerpt', 'content', 'image', 'category'));

$post = $pdo->query("SELECT id, title, slug, image, category FROM blog_posts WHERE id = 2")->fetch();
?><!DOCTYPE html>
<html lang="sq"><head><meta charset="utf-8"><title>Update blog post 2</title>
<style>body{font-family:system-ui;max-width:700px;margin:40px auto;padding:0 20px;color:#0f172a}
.ok{color:#059669;font-weight:600}
.box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:18px;margin:14px 0}
.warn{background:#fef3c7;border-left:4px solid #f59e0b;padding:14px;border-radius:6px;margin-top:24px}
code{background:#e2e8f0;padding:2px 6px;border-radius:4px;font-size:.9em}</style></head>
<body>
<h1 class="ok">✅ Postimi i dytë u përditësua</h1>

<div class="box">
  <strong>Titulli:</strong> <?= e($post['title']) ?><br>
  <strong>Slug:</strong> <code><?= e($post['slug']) ?></code><br>
  <strong>Imazhi:</strong> <code><?= e($post['image']) ?></code><br>
  <strong>Kategoria:</strong> <?= e($post['category']) ?>
</div>

<p><a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>" style="display:inline-block;background:#4f46e5;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">→ Shih postimin live</a></p>

<div class="warn">
  <strong>Hap tjetër:</strong> fshije fajllin <code>update_blog2.php</code> tani që mbaroi.
</div>
</body></html>
