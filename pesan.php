<?php
require __DIR__ . '/includes/init.php';
require_login();
$uid = user_id();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$p = ambil("SELECT * FROM properti WHERE id = ? AND status = 'aktif' AND owner_id <> ?", [$id, $uid])->fetch();
if (!$p) { flash_set('Properti tidak tersedia.'); redirect('jelajah.php'); }

$hari = date('Y-m-d');
$d = ['check_in' => '', 'check_out' => '', 'tamu' => '1'];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($d as $k => $_) $d[$k] = trim($_POST[$k] ?? '');

    if (!csrf_ok()) {
        $err['check_in'] = 'Sesi form kedaluwarsa. Muat ulang halaman.';
    } else {
        if (!tgl_valid($d['check_in'])) $err['check_in'] = 'Pilih tanggal yang valid.';
        elseif ($d['check_in'] < $hari) $err['check_in'] = 'Tanggal check-in tidak boleh sudah lewat.';
        if (!tgl_valid($d['check_out'])) $err['check_out'] = 'Pilih tanggal yang valid.';
        elseif (!isset($err['check_in']) && $d['check_out'] <= $d['check_in']) $err['check_out'] = 'Check-out harus setelah check-in.';
        if (!ctype_digit($d['tamu']) || (int)$d['tamu'] < 1 || (int)$d['tamu'] > (int)$p['kapasitas'])
            $err['tamu'] = 'Jumlah tamu 1 sampai ' . (int)$p['kapasitas'] . '.';
    }

    if (!$err) {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            // kunci baris properti supaya dua pesanan tidak bisa masuk di tanggal yang sama
            $pdo->prepare('SELECT id FROM properti WHERE id = ? FOR UPDATE')->execute([$id]);
            $bentrok = (int)ambil("SELECT COUNT(*) FROM pemesanan WHERE properti_id = ? AND status IN ('menunggu','dikonfirmasi')
                                   AND check_in < ? AND check_out > ?", [$id, $d['check_out'], $d['check_in']])->fetchColumn();
            if ($bentrok > 0) {
                $pdo->rollBack();
                $err['check_in'] = 'Tanggal itu sudah terisi. Pilih tanggal lain.';
            } else {
                $malam = (int)((strtotime($d['check_out']) - strtotime($d['check_in'])) / 86400);
                ambil('INSERT INTO pemesanan (properti_id, user_id, check_in, check_out, tamu, total) VALUES (?,?,?,?,?,?)',
                      [$id, $uid, $d['check_in'], $d['check_out'], (int)$d['tamu'], $malam * (int)$p['harga_malam']]);
                $pdo->commit();
                flash_set('Pemesanan dibuat. Menunggu konfirmasi pemilik.');
                redirect('dashboard.php#pemesanan');
            }
        } catch (Throwable $t) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $t;
        }
    }
}

$title = 'Pesan ' . $p['nama'] . ' | Singgah'; $page = 'dash'; $on = 'jelajah'; $nosearch = true;
require __DIR__ . '/includes/shell_top.php';
?>
<h1>Pesan <?= e($p['nama']) ?></h1>
<p class="sub"><?= e($p['kota']) ?> · <?= rupiah($p['harga_malam']) ?> per malam · maksimal <?= (int)$p['kapasitas'] ?> tamu</p>
<div class="pn" style="max-width:560px;margin-top:1rem">
<form method="post" action="pesan.php?id=<?= $id ?>" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<?php
fld('check_in', 'Check-in', '<input id="check_in" name="check_in" type="date" min="' . $hari . '" value="' . e($d['check_in']) . '">', $err);
fld('check_out', 'Check-out', '<input id="check_out" name="check_out" type="date" min="' . $hari . '" value="' . e($d['check_out']) . '">', $err);
fld('tamu', 'Jumlah tamu', '<input id="tamu" name="tamu" type="number" min="1" max="' . (int)$p['kapasitas'] . '" value="' . e($d['tamu']) . '">', $err);
?>
<p class="sub">Total dihitung otomatis dari jumlah malam saat pesanan disimpan.</p>
<button class="mini go" type="submit">Pesan sekarang</button> <a class="mini" href="jelajah.php">Batal</a>
</form></div>
<?php require __DIR__ . '/includes/shell_bottom.php';