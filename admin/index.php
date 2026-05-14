<?php
/**
 * Mini admin panel — view registrations and contact messages.
 *
 * SECURITY: this is a minimal HTTP Basic Auth wrapper. For production,
 * replace with a real session-based login system. Change the credentials
 * below BEFORE deploying anywhere public.
 */

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'change-me-now');  // <-- change this!

if (!isset($_SERVER['PHP_AUTH_USER']) ||
    $_SERVER['PHP_AUTH_USER'] !== ADMIN_USER ||
    $_SERVER['PHP_AUTH_PW']   !== ADMIN_PASS) {
    header('WWW-Authenticate: Basic realm="Admin Area"');
    header('HTTP/1.0 401 Unauthorized');
    exit('Kërkohet autentifikimi.');
}

require_once __DIR__ . '/../config/db.php';

$tab = $_GET['tab'] ?? 'registrations';

if ($tab === 'messages') {
    $rows = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
} else {
    $rows = $pdo->query('
        SELECT r.*, c.title AS course_title
        FROM registrations r
        LEFT JOIN courses c ON c.id = r.course_id
        ORDER BY r.created_at DESC
    ')->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<title>Admin — Shkolla Digjitale Gjilan</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

<header class="bg-indigo-900 text-white">
  <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
    <h1 class="font-bold">Admin Panel — Shkolla Digjitale Gjilan</h1>
    <a href="../index.php" class="text-sm text-indigo-200 hover:text-white">← Kthehu te faqja</a>
  </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-8">
  <div class="flex gap-2 mb-6">
    <a href="?tab=registrations" class="px-4 py-2 rounded-lg font-semibold <?= $tab === 'registrations' ? 'bg-indigo-700 text-white' : 'bg-white text-slate-700 hover:bg-slate-50' ?>">Regjistrimet</a>
    <a href="?tab=messages"      class="px-4 py-2 rounded-lg font-semibold <?= $tab === 'messages' ? 'bg-indigo-700 text-white' : 'bg-white text-slate-700 hover:bg-slate-50' ?>">Mesazhet</a>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <?php if ($tab === 'registrations'): ?>
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
          <tr>
            <th class="px-4 py-3 text-left">Data</th>
            <th class="px-4 py-3 text-left">Nxënësi</th>
            <th class="px-4 py-3 text-left">Mosha</th>
            <th class="px-4 py-3 text-left">Prindi</th>
            <th class="px-4 py-3 text-left">Kontakt</th>
            <th class="px-4 py-3 text-left">Kursi</th>
            <th class="px-4 py-3 text-left">Mënyra</th>
            <th class="px-4 py-3 text-left">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (!$rows): ?>
          <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">Nuk ka regjistrime ende.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 text-slate-500 whitespace-nowrap"><?= date('d.m.Y H:i', strtotime($r['created_at'])) ?></td>
            <td class="px-4 py-3 font-medium"><?= e($r['student_name']) ?></td>
            <td class="px-4 py-3"><?= (int)$r['student_age'] ?></td>
            <td class="px-4 py-3"><?= e($r['parent_name']) ?></td>
            <td class="px-4 py-3"><a href="mailto:<?= e($r['email']) ?>" class="text-indigo-700 hover:underline"><?= e($r['email']) ?></a><br><span class="text-xs text-slate-500"><?= e($r['phone']) ?></span></td>
            <td class="px-4 py-3"><?= e($r['course_title'] ?? '—') ?></td>
            <td class="px-4 py-3 capitalize"><?= e($r['preferred_mode']) ?></td>
            <td class="px-4 py-3">
              <span class="text-xs font-semibold px-2 py-1 rounded-full bg-amber-50 text-amber-700"><?= e($r['status']) ?></span>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    <?php else: ?>
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
          <tr>
            <th class="px-4 py-3 text-left">Data</th>
            <th class="px-4 py-3 text-left">Emri</th>
            <th class="px-4 py-3 text-left">Email</th>
            <th class="px-4 py-3 text-left">Subjekti</th>
            <th class="px-4 py-3 text-left">Mesazhi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Nuk ka mesazhe ende.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <tr class="hover:bg-slate-50 align-top">
            <td class="px-4 py-3 text-slate-500 whitespace-nowrap"><?= date('d.m.Y H:i', strtotime($r['created_at'])) ?></td>
            <td class="px-4 py-3 font-medium"><?= e($r['name']) ?><br><span class="text-xs text-slate-500"><?= e($r['phone']) ?></span></td>
            <td class="px-4 py-3"><a href="mailto:<?= e($r['email']) ?>" class="text-indigo-700 hover:underline"><?= e($r['email']) ?></a></td>
            <td class="px-4 py-3"><?= e($r['subject']) ?></td>
            <td class="px-4 py-3 max-w-md text-slate-600"><?= nl2br(e($r['message'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <p class="text-xs text-slate-500 mt-6">Ky panel është një version minimal. Për menaxhim më të avancuar (CRUD i kurseve, blog-ut, etj.), përdor phpMyAdmin.</p>
</main>

</body>
</html>
