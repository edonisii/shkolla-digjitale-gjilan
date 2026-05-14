<?php
if (!isset($pdo)) { require_once __DIR__ . '/../config/db.php'; }
$page = current_page();
$pageTitle = $pageTitle ?? 'Shkolla Digjitale Gjilan';
$pageDescription = $pageDescription ?? 'Kurrikulë profesionale e programimit për fëmijë dhe të rinj 8-18 vjeç në Gjilan, Kosovë.';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> — Shkolla Digjitale Gjilan</title>
<meta name="description" content="<?= e($pageDescription) ?>">

<!-- Tailwind via CDN (replace with a built CSS file for production) -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brand: {
            50:  '#eef2ff',
            100: '#e0e7ff',
            200: '#c7d2fe',
            300: '#a5b4fc',
            400: '#818cf8',
            500: '#6366f1',
            600: '#4f46e5',
            700: '#4338ca',
            800: '#3730a3',
            900: '#312e81',
            950: '#1e1b4b'
          }
        },
        fontFamily: {
          sans: ['Inter', 'system-ui', 'sans-serif'],
          display: ['Poppins', 'Inter', 'system-ui', 'sans-serif']
        },
        animation: {
          'fade-up':   'fadeUp 0.6s ease-out forwards',
          'fade-in':   'fadeIn 0.6s ease-out forwards',
          'float':     'float 6s ease-in-out infinite',
        },
        keyframes: {
          fadeUp: { '0%': { opacity: 0, transform: 'translateY(20px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
          fadeIn: { '0%': { opacity: 0 }, '100%': { opacity: 1 } },
          float:  { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-12px)' } }
        }
      }
    }
  }
</script>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/custom.css') ?>">
</head>
<body class="font-sans bg-white text-slate-800 antialiased">

<!-- ===== Top bar ===== -->
<div class="hidden md:block bg-brand-950 text-brand-100 text-sm">
  <div class="max-w-7xl mx-auto px-4 py-2 flex justify-between items-center">
    <div class="flex items-center gap-5">
      <a href="tel:<?= e(get_setting($pdo,'phone')) ?>" class="hover:text-white inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2.28a2 2 0 011.94 1.515l.7 2.79a2 2 0 01-.45 1.81l-1.27 1.52a16 16 0 006.59 6.59l1.52-1.27a2 2 0 011.81-.45l2.79.7A2 2 0 0121 18.72V21a2 2 0 01-2 2A18 18 0 013 5z"/></svg>
        <?= e(get_setting($pdo,'phone')) ?>
      </a>
      <a href="mailto:<?= e(get_setting($pdo,'email')) ?>" class="hover:text-white inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <?= e(get_setting($pdo,'email')) ?>
      </a>
    </div>
    <div class="flex items-center gap-3">
      <a href="<?= e(get_setting($pdo,'facebook','#')) ?>" target="_blank" class="hover:text-white" aria-label="Facebook">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.261c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
      </a>
      <a href="<?= e(get_setting($pdo,'instagram','#')) ?>" target="_blank" class="hover:text-white" aria-label="Instagram">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.336 3.608 1.311.975.975 1.249 2.242 1.311 3.608.058 1.266.069 1.646.069 4.85s-.012 3.584-.069 4.85c-.062 1.366-.336 2.633-1.311 3.608-.975.975-2.242 1.249-3.608 1.311-1.266.058-1.646.069-4.85.069s-3.584-.012-4.85-.069c-1.366-.062-2.633-.336-3.608-1.311-.975-.975-1.249-2.242-1.311-3.608C2.175 15.747 2.163 15.367 2.163 12s.012-3.584.07-4.85c.062-1.366.336-2.633 1.311-3.608.975-.975 2.242-1.249 3.608-1.311C8.416 2.175 8.796 2.163 12 2.163zm0 1.838c-3.142 0-3.514.012-4.752.068-.927.042-1.69.193-2.32.823-.63.63-.78 1.393-.823 2.32-.057 1.238-.068 1.61-.068 4.752s.011 3.514.068 4.752c.042.927.193 1.69.823 2.32.63.63 1.393.78 2.32.823 1.238.057 1.61.068 4.752.068s3.514-.011 4.752-.068c.927-.042 1.69-.193 2.32-.823.63-.63.78-1.393.823-2.32.057-1.238.068-1.61.068-4.752s-.011-3.514-.068-4.752c-.042-.927-.193-1.69-.823-2.32-.63-.63-1.393-.78-2.32-.823C15.514 4.013 15.142 4 12 4zm0 3.838a4.162 4.162 0 110 8.324 4.162 4.162 0 010-8.324zm0 6.862a2.7 2.7 0 100-5.4 2.7 2.7 0 000 5.4zm5.405-7.04a.974.974 0 11-1.948 0 .974.974 0 011.948 0z"/></svg>
      </a>
      <a href="<?= e(get_setting($pdo,'linkedin','#')) ?>" target="_blank" class="hover:text-white" aria-label="LinkedIn">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.063 2.063 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
      </a>
    </div>
  </div>
</div>

<!-- ===== Main nav ===== -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-100 shadow-sm">
  <nav class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
    <a href="<?= url('index.php') ?>" class="flex items-center" aria-label="Shkolla Digjitale Gjilan — Ballina">
      <img src="<?= url('assets/images/logo2.webp') ?>"
           alt="Shkolla Digjitale Gjilan"
           class="h-12 md:h-14 w-auto">
    </a>

    <ul class="hidden lg:flex items-center gap-1 font-medium">
      <?php
      $nav = [
        'index'    => 'Ballina',
        'about'    => 'Rreth Nesh',
        'courses'  => 'Kurset',
        'blog'     => 'Blog',
        'contact'  => 'Kontakt',
      ];
      foreach ($nav as $slug => $label):
        $active = $page === $slug;
      ?>
        <li>
          <a href="<?= url($slug . '.php') ?>"
             class="px-4 py-2 rounded-lg transition <?= $active ? 'text-brand-700 bg-brand-50' : 'text-slate-700 hover:text-brand-700 hover:bg-slate-50' ?>">
            <?= $label ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="flex items-center gap-2">
      <a href="<?= url('register.php') ?>"
         class="hidden sm:inline-flex items-center gap-2 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg transition">
        Regjistrohu
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
      </a>

      <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg hover:bg-slate-100" aria-label="Hap menynë">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </nav>

  <!-- Mobile menu -->
  <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-100 bg-white">
    <ul class="px-4 py-3 space-y-1">
      <?php foreach ($nav as $slug => $label): $active = $page === $slug; ?>
        <li>
          <a href="<?= url($slug . '.php') ?>" class="block px-4 py-2.5 rounded-lg <?= $active ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' ?>">
            <?= $label ?>
          </a>
        </li>
      <?php endforeach; ?>
      <li class="pt-2">
        <a href="<?= url('register.php') ?>" class="block text-center bg-brand-600 text-white font-semibold px-4 py-2.5 rounded-lg">Regjistrohu</a>
      </li>
    </ul>
  </div>
</header>
