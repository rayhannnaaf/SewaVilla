<?php
require __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int)($_POST['id'] ?? 0);
    $aktif = (int)ambil("SELECT COUNT(*) FROM pemesanan b JOIN properti p ON p.id = b.properti_id
                         WHERE p.id = ? AND p.owner_id = ? AND b.status IN ('menunggu','dikonfirmasi') AND b.check_out >= ?",
                         [$id, user_id(), date('Y-m-d')])->fetchColumn();
    if ($aktif > 0) {
        flash_set('Properti masih punya pemesanan aktif. Batalkan dulu, atau ubah statusnya menjadi nonaktif.');
    } else {
        $st = ambil('DELETE FROM properti WHERE id = ? AND owner_id = ?', [$id, user_id()]);
        flash_set($st->rowCount() ? 'Properti dihapus.' : 'Properti tidak ditemukan.');
    }
}
redirect('properti.php');