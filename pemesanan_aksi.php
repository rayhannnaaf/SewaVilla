<?php
require __DIR__ . '/includes/init.php';
require_login();
$uid = user_id();
$kembali = ($_POST['kembali'] ?? '') === 'pemesanan.php' ? 'pemesanan.php' : 'dashboard.php#pemesanan';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int) ($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'konfirmasi') { // hanya pemilik properti
        $st = ambil("UPDATE pemesanan b JOIN properti p ON p.id = b.properti_id SET b.status = 'dikonfirmasi'
                     WHERE b.id = ? AND p.owner_id = ? AND b.status = 'menunggu'", [$id, $uid]);
        flash_set($st->rowCount() ? 'Pemesanan dikonfirmasi.' : 'Pemesanan tidak bisa dikonfirmasi.');
    } elseif ($aksi === 'batal') { // tamu atau pemilik
        $st = ambil("UPDATE pemesanan b JOIN properti p ON p.id = b.properti_id SET b.status = 'dibatalkan'
                     WHERE b.id = ? AND (b.user_id = ? OR p.owner_id = ?) AND b.status IN ('menunggu','dikonfirmasi')",
                     [$id, $uid, $uid]);
        flash_set($st->rowCount() ? 'Pemesanan dibatalkan.' : 'Pemesanan tidak bisa dibatalkan.');
    } elseif ($aksi === 'hapus') { // pemesan: menunggu atau dibatalkan, pemilik: dibatalkan
        $st = ambil("DELETE b FROM pemesanan b JOIN properti p ON p.id = b.properti_id
                     WHERE b.id = ? AND ((b.user_id = ? AND b.status IN ('menunggu','dibatalkan'))
                                      OR (p.owner_id = ? AND b.status = 'dibatalkan'))", [$id, $uid, $uid]);
        flash_set($st->rowCount() ? 'Pemesanan dihapus.' : 'Pemesanan ini tidak bisa dihapus.');
    }
}
redirect($kembali);