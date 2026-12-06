<?php
require __DIR__ . '/includes/init.php';
require_login();
$rows = ambil('SELECT * FROM properti WHERE owner_id = ? ORDER BY dibuat DESC', [user_id()])->fetchAll();
$flash = flash_get();
$title = 'Properti | Singgah'; $page = 'dash'; $on = 'properti';
require __DIR__ . '/includes/shell_top.php';
?>
<div class="hd"><h1>Properti saya</h1>
<span>
<form class="rowf" method="get" action="properti_pdf.php" target="_blank">
<select class="mini" name="status" aria-label="Filter status">
<option value="">Semua</option><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option>
</select>
<button class="mini" type="submit">Cetak PDF</button>
</form>
<a class="mini go" href="properti_form.php">Tambah properti</a>
</span></div>
<?php if ($flash): ?><p class="msg ok" role="status"><?= e($flash) ?></p><?php endif; ?>
<div class="pn"><div class="tw"><table>
<thead><tr><th>Nama</th><th>Kota</th><th>Tipe</th><th>Harga / malam</th><th>Kapasitas</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="7" style="text-align:center;color:#64748b">Belum ada properti. Klik "Tambah properti".</td></tr><?php endif; ?>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= e($r['nama']) ?></td><td><?= e($r['kota']) ?></td><td><?= e(ucfirst($r['tipe'])) ?></td>
<td><?= rupiah($r['harga_malam']) ?></td><td><?= (int)$r['kapasitas'] ?> tamu</td>
<td><span class="tag<?= $r['status'] === 'aktif' ? ' go' : '' ?>"><?= e(ucfirst($r['status'])) ?></span></td>
<td>
<a class="mini" href="properti_form.php?id=<?= (int)$r['id'] ?>">Ubah</a>
<form class="rowf" method="post" action="properti_hapus.php" onsubmit="return confirm('Hapus properti ini?')">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<button class="mini" type="submit">Hapus</button></form>
</td>
</tr>
<?php endforeach; ?>
</tbody></table></div><p class="empty">Tidak ada properti yang cocok dengan pencarian.</p></div>
<?php require __DIR__ . '/includes/shell_bottom.php';