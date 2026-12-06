<?php
require __DIR__ . '/includes/init.php';
require_login();
$uid = user_id();
$pilih = ambil("SELECT id, nama, kota FROM properti WHERE status = 'aktif' AND owner_id <> ? ORDER BY nama", [$uid])->fetchAll();

// pesanan terkonfirmasi yang sudah lewat otomatis selesai
ambil("UPDATE pemesanan SET status='selesai' WHERE status='dikonfirmasi' AND check_out < ?", [date('Y-m-d')]);

$label = ['menunggu' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
$peran = $_GET['peran'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT b.*, p.nama AS properti, p.owner_id, g.full_name AS pemesan,
               DATEDIFF(b.check_out, b.check_in) AS malam
        FROM pemesanan b
        JOIN properti p ON p.id = b.properti_id
        JOIN users g ON g.id = b.user_id WHERE ";
if ($peran === 'saya') {            // pesanan yang saya buat
    $sql .= 'b.user_id = ?';
    $args = [$uid];
} elseif ($peran === 'masuk') {     // pesanan masuk ke properti saya
    $sql .= 'p.owner_id = ?';
    $args = [$uid];
} else {
    $peran = '';
    $sql .= '(b.user_id = ? OR p.owner_id = ?)';
    $args = [$uid, $uid];
}
if (isset($label[$status])) {
    $sql .= ' AND b.status = ?';
    $args[] = $status;
} else {
    $status = '';
}
$rows = ambil($sql . ' ORDER BY b.check_in DESC LIMIT 200', $args)->fetchAll();

function aksi_btn($id, $aksi, $teks, $konfirm = '')
{
    return '<form class="rowf" method="post" action="pemesanan_aksi.php"'
        . ($konfirm ? ' onsubmit="return confirm(\'' . $konfirm . '\')"' : '') . '>'
        . '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'
        . '<input type="hidden" name="id" value="' . (int) $id . '">'
        . '<input type="hidden" name="aksi" value="' . $aksi . '">'
        . '<input type="hidden" name="kembali" value="pemesanan.php">'
        . '<button class="mini" type="submit">' . $teks . '</button></form> ';
}

$flash = flash_get();
$title = 'Pemesanan | Singgah';
$page = 'dash';
$on = 'pemesanan';
require __DIR__ . '/includes/shell_top.php';
?>
<div class="hd"><h1>Pemesanan</h1>
<form class="rowf" method="get" action="pesan.php">
<select class="mini" name="id" required aria-label="Pilih properti">
<?php if (!$pilih): ?>
<option value="">Belum ada properti dari pengguna lain</option>
<?php else: ?>
<option value="">Pilih properti</option>
<?php foreach ($pilih as $o): ?>
<option value="<?= (int) $o['id'] ?>"><?= e($o['nama']) ?> (<?= e($o['kota']) ?>)</option>
<?php endforeach; ?>
<?php endif; ?>
</select>
  <button class="mini" type="submit">Terapkan</button>
</form>

<div class="pn"><div class="tw"><table>
<thead><tr><th>Properti</th><th>Pemesan</th><th>Check-in</th><th>Check-out</th><th>Malam</th><th>Tamu</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="9" style="text-align:center;color:#64748b">Belum ada pemesanan yang cocok.</td></tr><?php endif; ?>
<?php foreach ($rows as $r):
    $tamu = (int) $r['user_id'] === $uid;
    $pemilik = (int) $r['owner_id'] === $uid; ?>
<tr>
<td><?= e($r['properti']) ?></td>
<td><?= e($r['pemesan']) ?><?= $tamu ? ' (kamu)' : '' ?></td>
<td><?= e(tgl_id($r['check_in'])) ?></td>
<td><?= e(tgl_id($r['check_out'])) ?></td>
<td><?= (int) $r['malam'] ?></td>
<td><?= (int) $r['tamu'] ?></td>
<td><?= rupiah($r['total']) ?></td>
<td><span class="tag<?= $r['status'] === 'dikonfirmasi' ? ' go' : ($r['status'] === 'dibatalkan' ? ' no' : '') ?>"><?= $label[$r['status']] ?></span></td>
<td style="white-space:nowrap">
<?php
if ($r['status'] === 'menunggu' && $pemilik) echo aksi_btn($r['id'], 'konfirmasi', 'Konfirmasi');
if ($r['status'] === 'menunggu' && $tamu) echo '<a class="mini" href="pemesanan_form.php?id=' . (int) $r['id'] . '">Ubah</a> ';
if (in_array($r['status'], ['menunggu', 'dikonfirmasi'], true) && ($tamu || $pemilik)) echo aksi_btn($r['id'], 'batal', 'Batalkan', 'Batalkan pemesanan ini?');
if (($tamu && in_array($r['status'], ['menunggu', 'dibatalkan'], true)) || ($pemilik && $r['status'] === 'dibatalkan')) echo aksi_btn($r['id'], 'hapus', 'Hapus', 'Hapus pemesanan ini secara permanen?');
?>
</td>
</tr>
<?php endforeach; ?>
</tbody></table></div><p class="empty">Tidak ada pemesanan yang cocok dengan pencarian.</p></div>
<?php require __DIR__ . '/includes/shell_bottom.php';