<?php
require __DIR__ . '/includes/init.php';
require_login();
$uid = user_id();
$hari = date('Y-m-d');

// pesanan terkonfirmasi yang sudah lewat otomatis selesai
ambil("UPDATE pemesanan SET status='selesai' WHERE status='dikonfirmasi' AND check_out < ?", [$hari]);

$rel = '(b.user_id = ? OR p.owner_id = ?)'; // pesanan saya atau pesanan di properti saya
$dari = 'FROM pemesanan b JOIN properti p ON p.id = b.properti_id JOIN users g ON g.id = b.user_id';

$aktif = ambil("SELECT COUNT(*) n, COALESCE(SUM(DATE(b.dibuat) = ?), 0) baru $dari
                WHERE $rel AND b.status IN ('menunggu','dikonfirmasi')", [$hari, $uid, $uid])->fetch();

$prop = ambil("SELECT COUNT(*) n, COALESCE(SUM(status = 'aktif'), 0) aktif FROM properti WHERE owner_id = ?", [$uid])->fetch();

// hunian: malam terisi 30 hari ke depan dibanding kapasitas malam properti aktif
$akhir = date('Y-m-d', strtotime('+30 days'));
$terisi = (int)ambil("SELECT COALESCE(SUM(GREATEST(0, DATEDIFF(LEAST(b.check_out, CAST(? AS DATE)), GREATEST(b.check_in, CAST(? AS DATE))))), 0)
                      $dari WHERE p.owner_id = ? AND b.status IN ('menunggu','dikonfirmasi','selesai')",
                      [$akhir, $hari, $uid])->fetchColumn();
$hunian = $prop['aktif'] > 0 ? min(100, (int)round($terisi / ($prop['aktif'] * 30) * 100)) : 0;

$pen = ambil("SELECT COALESCE(SUM(b.total), 0) jml, COUNT(*) n $dari
              WHERE p.owner_id = ? AND b.status IN ('dikonfirmasi','selesai') AND b.check_in BETWEEN ? AND ?",
              [$uid, date('Y-m-01'), date('Y-m-t')])->fetch();
if ((int)$pen['jml'] >= 1000000) { $pv = (int)round($pen['jml'] / 1000000); $ps = ' jt'; }
else { $pv = (int)round($pen['jml'] / 1000); $ps = ' rb'; }

// grafik check-in minggu ini
$sen = strtotime('monday this week');
$per = ambil("SELECT b.check_in, COUNT(*) $dari WHERE $rel AND b.status <> 'dibatalkan' AND b.check_in BETWEEN ? AND ?
              GROUP BY b.check_in", [$uid, $uid, date('Y-m-d', $sen), date('Y-m-d', strtotime('+6 days', $sen))])
        ->fetchAll(PDO::FETCH_KEY_PAIR);
$hrs = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
$jml = [];
for ($i = 0; $i < 7; $i++) $jml[] = (int)($per[date('Y-m-d', strtotime("+$i days", $sen))] ?? 0);
$maks = max(1, max($jml));

$kolom = 'b.id, b.user_id, b.status, b.dibuat, b.check_in, p.owner_id, p.nama AS properti, g.full_name AS tamu,
          DATEDIFF(b.check_out, b.check_in) AS malam';
$akt = ambil("SELECT $kolom $dari WHERE $rel ORDER BY b.dibuat DESC LIMIT 5", [$uid, $uid])->fetchAll();
$baris = ambil("SELECT $kolom $dari WHERE $rel ORDER BY b.check_in DESC LIMIT 50", [$uid, $uid])->fetchAll();
$properti = data_properti($uid);
$label = ['menunggu' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
function aksi_form(int $id, string $aksi, string $teks, string $konfirm = ''): string {
    return '<form class="rowf" method="post" action="pemesanan_aksi.php"'
        . ($konfirm ? ' onsubmit="return confirm(\'' . $konfirm . '\')"' : '') . '>'
        . '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'
        . '<input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="aksi" value="' . $aksi . '">'
        . '<button class="mini" type="submit">' . $teks . '</button></form>';
}

$flash = flash_get();
$title = 'Dashboard | Singgah';
$page = 'dash';
$on = 'dash';
require __DIR__ . '/includes/shell_top.php';
?>
<h1 class="rv">Selamat datang, <span data-user><?= e($nama) ?></span></h1>
<p class="sub rv" style="--d:.05s">Ringkasan pemesananmu dan pemesanan di properti milikmu.</p>
<?php if ($flash): ?><p class="msg ok" role="status"><?= e($flash) ?></p><?php endif; ?>

<div class="kpi">
<div class="k rv"><span>Pemesanan aktif</span><b data-count="<?= (int)$aktif['n'] ?>"><?= (int)$aktif['n'] ?></b><em><?= (int)$aktif['baru'] ?> baru hari ini</em></div>
<div class="k rv" style="--d:.07s"><span>Tingkat hunian</span><b data-count="<?= $hunian ?>" data-suf="%"><?= $hunian ?>%</b><em>30 hari ke depan</em></div>
<div class="k rv" style="--d:.14s"><span>Pendapatan bulan ini</span><b data-count="<?= $pv ?>" data-pre="Rp " data-suf="<?= $ps ?>">Rp <?= $pv . $ps ?></b><em><?= (int)$pen['n'] ?> pemesanan</em></div>
<div class="k rv" style="--d:.21s"><span>Properti terdaftar</span><b data-count="<?= (int)$prop['n'] ?>"><?= (int)$prop['n'] ?></b><em><?= (int)$prop['aktif'] ?> aktif</em></div>
</div>

<div class="grid2">
<div class="pn rv"><h3>Check-in minggu ini</h3>
<div class="bars"><?php foreach ($jml as $c): ?><i style="--h:<?= max(4, (int)round($c / $maks * 100)) ?>%" title="<?= $c ?> check-in"></i><?php endforeach; ?></div>
<div class="days"><?php foreach ($hrs as $h): ?><span><?= $h ?></span><?php endforeach; ?></div></div>
<div class="pn rv" style="--d:.1s"><h3>Aktivitas terbaru</h3><ul class="act">
<?php if (!$akt): ?><li>Belum ada aktivitas.<time></time></li><?php endif; ?>
<?php foreach ($akt as $r):
  $siapa = (int)$r['user_id'] === $uid ? 'Kamu' : $r['tamu'];
  $teks = $r['status'] === 'dibatalkan'
      ? "Pesanan {$r['properti']} oleh $siapa dibatalkan"
      : "$siapa memesan {$r['properti']}, {$r['malam']} malam"; ?>
<li><?= e($teks) ?><time><?= e(waktu_lalu($r['dibuat'])) ?></time></li>
<?php endforeach; ?></ul></div>
</div>
<div class="pn rv" id="properti">
<div class="hd"><h3>Properti saya</h3>
<span><a class="mini" href="properti.php">Kelola</a> <a class="mini go" href="properti_pdf.php" target="_blank" rel="noopener">Cetak PDF</a></span></div>
<div class="tw"><table><thead><tr><th>Properti</th><th>Kota</th><th>Harga / malam</th><th>Status</th><th>Pesanan</th><th>Pendapatan</th></tr></thead><tbody>
<?php if (!$properti): ?><tr><td colspan="6" style="text-align:center;color:#64748b">Belum ada properti. Tambahkan lewat menu Properti.</td></tr><?php endif; ?>
<?php foreach (array_slice($properti, 0, 5) as $r): ?>
<tr>
<td><?= e($r['nama']) ?></td>
<td><?= e($r['kota']) ?></td>
<td><?= rupiah($r['harga_malam']) ?></td>
<td><span class="tag<?= $r['status'] === 'aktif' ? ' go' : '' ?>"><?= e(ucfirst($r['status'])) ?></span></td>
<td><?= (int)$r['jml_pesanan'] ?></td>
<td><?= rupiah($r['pendapatan']) ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php if (count($properti) > 5): ?><p class="sub" style="margin-top:.75rem">Menampilkan 5 dari <?= count($properti) ?> properti. <a href="properti.php">Lihat semua</a></p><?php endif; ?>
</div>
<div class="pn rv" id="pemesanan"><h3>Daftar pemesanan</h3>
<div class="tw"><table><thead><tr><th>Tamu</th><th>Properti</th><th>Check-in</th><th>Malam</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$baris): ?><tr><td colspan="6" style="text-align:center;color:#64748b">Belum ada pemesanan. Coba pesan lewat menu Jelajah.</td></tr><?php endif; ?>
<?php foreach ($baris as $r):
  $pemilik = (int)$r['owner_id'] === $uid;
  $tamu = (int)$r['user_id'] === $uid; ?>
<tr>
<td><?= e($r['tamu']) ?><?= $tamu ? ' (kamu)' : '' ?></td>
<td><?= e($r['properti']) ?></td>
<td><?= e(tgl_id($r['check_in'])) ?></td>
<td><?= (int)$r['malam'] ?></td>
<td><span class="tag<?= $r['status'] === 'dikonfirmasi' ? ' go' : ($r['status'] === 'dibatalkan' ? ' no' : '') ?>"><?= $label[$r['status']] ?></span></td>
<td>
<?php if ($r['status'] === 'menunggu' && $pemilik) echo aksi_form((int)$r['id'], 'konfirmasi', 'Konfirmasi'); ?>
<?php if (in_array($r['status'], ['menunggu', 'dikonfirmasi'], true) && ($pemilik || $tamu)) echo aksi_form((int)$r['id'], 'batal', 'Batalkan', 'Batalkan pemesanan ini?'); ?>
</td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<p class="empty">Tidak ada pemesanan yang cocok dengan pencarian.</p></div>
<?php require __DIR__ . '/includes/shell_bottom.php';