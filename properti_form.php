<?php
require __DIR__ . '/includes/init.php';
require_login();
$uid = user_id();
$tipe = ['villa', 'rumah', 'kamar', 'apartemen'];
$stat = ['aktif', 'nonaktif'];
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$d = ['nama' => '', 'kota' => '', 'tipe' => 'villa', 'harga_malam' => '', 'kapasitas' => '2', 'status' => 'aktif', 'deskripsi' => ''];
$err = [];

if ($id) {
    $d = ambil('SELECT * FROM properti WHERE id = ? AND owner_id = ?', [$id, $uid])->fetch();
    if (!$d) { flash_set('Properti tidak ditemukan.'); redirect('properti.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nama', 'kota', 'tipe', 'harga_malam', 'kapasitas', 'status', 'deskripsi'] as $k) $d[$k] = trim($_POST[$k] ?? '');

    if (!csrf_ok()) {
        $err['nama'] = 'Sesi form kedaluwarsa. Muat ulang halaman.';
    } else {
        if ($d['nama'] === '') $err['nama'] = 'Kolom ini wajib diisi.';
        elseif (mb_strlen($d['nama']) > 120) $err['nama'] = 'Maksimal 120 karakter.';
        if ($d['kota'] === '') $err['kota'] = 'Kolom ini wajib diisi.';
        elseif (mb_strlen($d['kota']) > 80) $err['kota'] = 'Maksimal 80 karakter.';
        if (!in_array($d['tipe'], $tipe, true)) $err['tipe'] = 'Tipe tidak dikenal.';
        if (!ctype_digit($d['harga_malam']) || (int)$d['harga_malam'] < 1 || strlen($d['harga_malam']) > 9) $err['harga_malam'] = 'Isi angka rupiah yang wajar, tanpa titik.';
        if (!ctype_digit($d['kapasitas']) || (int)$d['kapasitas'] < 1 || (int)$d['kapasitas'] > 50) $err['kapasitas'] = 'Isi 1 sampai 50.';
        if (!in_array($d['status'], $stat, true)) $err['status'] = 'Status tidak dikenal.';
    }

    if (!$err) {
        $v = [$d['nama'], $d['kota'], $d['tipe'], (int)$d['harga_malam'], (int)$d['kapasitas'], $d['status'], $d['deskripsi']];
        if ($id) { // UPDATE
            ambil('UPDATE properti SET nama=?, kota=?, tipe=?, harga_malam=?, kapasitas=?, status=?, deskripsi=? WHERE id=? AND owner_id=?', [...$v, $id, $uid]);
            flash_set('Properti diperbarui.');
        } else {   // CREATE
            ambil('INSERT INTO properti (nama, kota, tipe, harga_malam, kapasitas, status, deskripsi, owner_id) VALUES (?,?,?,?,?,?,?,?)', [...$v, $uid]);
            flash_set('Properti ditambahkan.');
        }
        redirect('properti.php');
    }
}

$title = ($id ? 'Ubah properti' : 'Tambah properti') . ' | Singgah'; $page = 'dash'; $on = 'properti'; $nosearch = true;
require __DIR__ . '/includes/shell_top.php';
?>
<h1><?= $id ? 'Ubah properti' : 'Tambah properti' ?></h1>
<div class="pn" style="max-width:560px;margin-top:1rem">
<form method="post" action="properti_form.php<?= $id ? '?id=' . $id : '' ?>" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<?php
fld('nama', 'Nama properti', '<input id="nama" name="nama" type="text" value="' . e($d['nama']) . '">', $err);
fld('kota', 'Kota', '<input id="kota" name="kota" type="text" value="' . e($d['kota']) . '">', $err);
fld('tipe', 'Tipe', '<select id="tipe" name="tipe">' . opsi($tipe, $d['tipe']) . '</select>', $err);
fld('harga_malam', 'Harga per malam (Rp)', '<input id="harga_malam" name="harga_malam" type="text" inputmode="numeric" placeholder="750000" value="' . e($d['harga_malam']) . '">', $err);
fld('kapasitas', 'Kapasitas tamu', '<input id="kapasitas" name="kapasitas" type="number" min="1" max="50" value="' . e($d['kapasitas']) . '">', $err);
fld('status', 'Status', '<select id="status" name="status">' . opsi($stat, $d['status']) . '</select>', $err);
fld('deskripsi', 'Deskripsi', '<textarea id="deskripsi" name="deskripsi" rows="4">' . e($d['deskripsi']) . '</textarea>', $err);
?>
<button class="mini go" type="submit">Simpan</button> <a class="mini" href="properti.php">Batal</a>
</form></div>
<?php require __DIR__ . '/includes/shell_bottom.php';