<?php
require __DIR__ . '/includes/init.php';
require_login();
$uid = user_id();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$b = ambil("SELECT b.*, p.nama AS properti, p.harga_malam, p.kapasitas
            FROM pemesanan b JOIN properti p ON p.id = b.properti_id
            WHERE b.id = ? AND b.user_id = ?", [$id, $uid])->fetch();
if (!$b || $b['status'] !== 'menunggu') {
    flash_set('Pemesanan hanya bisa diubah oleh pemesannya selama masih berstatus menunggu.');
    redirect('pemesanan.php');
}

$hari = date('Y-m-d');
$d = ['check_in' => $b['check_in'], 'check_out' => $b['check_out'], 'tamu' => (string) $b['tamu']];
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
        if (!ctype_digit($d['tamu']) || (int) $d['tamu'] < 1 || (int) $d['tamu'] > (int) $b['kapasitas'])
            $err['tamu'] = 'Jumlah tamu 1 sampai ' . (int) $b['kapasitas'] . '.';
    }

    if (!$err) {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('SELECT id FROM properti WHERE id = ? FOR UPDATE')->execute([$b['properti_id']]);
            // pastikan belum dikonfirmasi atau dibatalkan pemilik saat form dibuka
            $masih = ambil('SELECT status FROM pemesanan WHERE id = ? AND user_id = ? FOR UPDATE', [$id, $uid])->fetchColumn();
            if ($masih !== 'menunggu') {
                $pdo->rollBack();
                flash_set('Pemesanan sudah tidak bisa diubah.');
                redirect('pemesanan.php');
            }
            $bentrok = (int) ambil("SELECT COUNT(*) FROM pemesanan
                                    WHERE properti_id = ? AND id <> ? AND status IN ('menunggu','dikonfirmasi')
                                    AND check_in < ? AND check_out > ?",
                                    [$b['properti_id'], $id, $d['check_out'], $d['check_in']])->fetchColumn();
            if ($bentrok > 0) {
                $pdo->rollBack();
                $err['check_in'] = 'Tanggal itu sudah terisi. Pilih tanggal lain.';
            } else {
                $malam = (int) ((strtotime($d['check_out']) - strtotime($d['check_in'])) / 86400);
                ambil('UPDATE pemesanan SET check_in = ?, check_out = ?, tamu = ?, total = ? WHERE id = ? AND user_id = ?',
                      [$d['check_in'], $d['check_out'], (int) $d['tamu'], $malam * (int) $b['harga_malam'], $id, $uid]);
                $pdo->commit();
                flash_set('Pemesanan diperbarui.');
                redirect('pemesanan.php');
            }
        } catch (Throwable $t) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $t;
        }
    }
}

$title = 'Ubah pemesanan | Singgah';
$page = 'dash';
$on = 'pemesanan';
$nosearch = true;
require __DIR__ . '/includes/shell_top.php';
?>
<h1>Ubah pemesanan</h1>
<p class="sub"><?= e($b['properti']) ?> · <?= rupiah($b['harga_malam']) ?> per malam · maksimal <?= (int) $b['kapasitas'] ?> tamu</p>
<div class="pn" style="max-width:560px;margin-top:1rem">
<form method="post" action="pemesanan_form.php?id=<?= $id ?>" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<?php
fld('check_in', 'Check-in', '<input id="check_in" name="check_in" type="date" min="' . $hari . '" value="' . e($d['check_in']) . '">', $err);
fld('check_out', 'Check-out', '<input id="check_out" name="check_out" type="date" min="' . $hari . '" value="' . e($d['check_out']) . '">', $err);
fld('tamu', 'Jumlah tamu', '<input id="tamu" name="tamu" type="number" min="1" max="' . (int) $b['kapasitas'] . '" value="' . e($d['tamu']) . '">', $err);
?>
<p class="sub">Total dihitung ulang dengan harga per malam saat ini.</p>
<button class="mini go" type="submit">Simpan perubahan</button> <a class="mini" href="pemesanan.php">Batal</a>
</form></div>
<?php require __DIR__ . '/includes/shell_bottom.php';