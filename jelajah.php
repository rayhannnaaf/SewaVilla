<?php
require __DIR__ . '/includes/init.php';
require_login();
$rows = ambil("SELECT p.*, u.full_name AS pemilik FROM properti p JOIN users u ON u.id = p.owner_id
               WHERE p.status = 'aktif' AND p.owner_id <> ? ORDER BY p.dibuat DESC LIMIT 100", [user_id()])->fetchAll();
$flash = flash_get();
$title = 'Jelajah | Singgah'; $page = 'dash'; $on = 'jelajah';
require __DIR__ . '/includes/shell_top.php';
?>
<h1>Jelajah properti</h1>
<p class="sub">Pilih properti, lalu pesan untuk tanggal yang kamu mau.</p>
<?php if ($flash): ?><p class="msg ok" role="status"><?= e($flash) ?></p><?php endif; ?>
<div class="pn"><div class="tw"><table>
<thead><tr><th>Properti</th><th>Kota</th><th>Tipe</th><th>Harga / malam</th><th>Kapasitas</th><th>Pemilik</th><th></th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="7" style="text-align:center;color:#64748b">Belum ada properti dari pengguna lain.</td></tr><?php endif; ?>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= e($r['nama']) ?></td><td><?= e($r['kota']) ?></td><td><?= e(ucfirst($r['tipe'])) ?></td>
<td><?= rupiah($r['harga_malam']) ?></td><td><?= (int)$r['kapasitas'] ?> tamu</td><td><?= e($r['pemilik']) ?></td>
<td><a class="mini go" href="pesan.php?id=<?= (int)$r['id'] ?>">Pesan</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div><p class="empty">Tidak ada properti yang cocok dengan pencarian.</p></div>
<?php require __DIR__ . '/includes/shell_bottom.php';