<?php
// butuh: $title, $page, $on (menu aktif). Opsional: $nosearch = true
$nama = $_SESSION['user']['nama'];
$ini = inisial($nama);
$nosearch = $nosearch ?? false;
function nav_on(string $k): string { global $on; return $on === $k ? ' class="on"' : ''; }
require __DIR__ . '/head.php';
?><div class="app">
<aside class="sb">
<a href="index.php" class="logo"><b></b>Singgah</a>
<a href="dashboard.php"<?= nav_on('dash') ?>><i data-lucide="layout-dashboard"></i>Ringkasan</a>
<a href="properti.php"<?= nav_on('properti') ?>><i data-lucide="home"></i>Properti</a>
<a href="jelajah.php"<?= nav_on('jelajah') ?>><i data-lucide="compass"></i>Jelajah</a>
<a href="pemesanan.php"<?= nav_on('pemesanan') ?>><i data-lucide="list-checks"></i>Pemesanan</a>
<a href="#"><i data-lucide="calendar"></i>Kalender</a>
<a href="#"><i data-lucide="star"></i>Ulasan</a>
<a href="#"><i data-lucide="settings"></i>Pengaturan</a>
<a href="logout.php" class="out" data-out><i data-lucide="log-out"></i>Keluar</a>
</aside>
<div class="main">
<header class="top">
<button class="menu" aria-label="Buka menu" aria-expanded="false"><i data-lucide="menu"></i></button>
<div class="srch"<?= $nosearch ? ' hidden' : '' ?>><i data-lucide="search"></i><input id="q" type="search" placeholder="Cari tamu atau properti" aria-label="Cari"></div>
<div class="me"><span data-user><?= e($nama) ?></span><div class="av" data-ini><?= e($ini) ?></div></div>
</header>
<div class="pg">