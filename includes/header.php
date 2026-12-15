<?php
$pageTitle = $pageTitle ?? 'Cuci mobil panggilan di Palembang';
$activePage = $activePage ?? '';
$requestPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
if (!str_contains($requestPath, '/admin/')) track('page_view');
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Temukan mitra cuci mobil panggilan di Palembang. Pilih layanan, jadwal, dan pesan dari rumah.">
  <title><?= e($pageTitle) ?>  WashOnHome</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body>
<header class="site-header"><div class="container nav-wrap">
  <a class="brand" href="<?= e(url('index.php')) ?>"><span class="brand-mark">W</span><span>Wash<span class="brand-blue">On</span>Home</span></a>
  <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">Menu</button>
  <nav class="main-nav">
    <a class="<?= $activePage==='home'?'selected':'' ?>" href="<?= e(url('index.php')) ?>">Beranda</a>
    <a href="<?= e(url('index.php#tentang')) ?>">Tentang Kami</a><a href="<?= e(url('index.php#layanan')) ?>">Layanan</a>
    <a class="<?= $activePage==='partners'?'selected':'' ?>" href="<?= e(url('partners.php')) ?>">Cari Mitra</a>
    <a href="<?= e(url('index.php#cara-kerja')) ?>">Cara Kerja</a><a href="<?= e(url('index.php#kontak')) ?>">Kontak</a>
    <a class="nav-partner" href="<?= e(url('join.php')) ?>">Daftar Mitra <span></span></a>
  </nav>
</div></header>
<?php if (!empty($_SESSION['flash'])): [$flashMessage,$flashType] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="container"><div class="flash <?= e($flashType) ?>"><?= e($flashMessage) ?></div></div>
<?php endif; ?>
<main>
