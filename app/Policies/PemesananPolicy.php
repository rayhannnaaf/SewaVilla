<?php

namespace App\Policies;

use App\Models\Pemesanan;
use App\Models\User;

class PemesananPolicy
{
    private function pemesan(User $user, Pemesanan $p): bool
    {
        return (int) $p->user_id === (int) $user->id;
    }

    private function pemilik(User $user, Pemesanan $p): bool
    {
        return (int) $p->properti->owner_id === (int) $user->id;
    }

    // ubah: hanya pemesan, selama masih menunggu
    public function update(User $user, Pemesanan $p): bool
    {
        return $this->pemesan($user, $p) && $p->status === 'menunggu';
    }

    // konfirmasi: hanya pemilik properti
    public function konfirmasi(User $user, Pemesanan $p): bool
    {
        return $this->pemilik($user, $p) && $p->status === 'menunggu';
    }

    // batal: pemesan atau pemilik
    public function batal(User $user, Pemesanan $p): bool
    {
        return ($this->pemesan($user, $p) || $this->pemilik($user, $p))
            && in_array($p->status, ['menunggu', 'dikonfirmasi'], true);
    }

    // hapus: pemesan (menunggu/dibatalkan), pemilik (hanya dibatalkan)
    public function delete(User $user, Pemesanan $p): bool
    {
        return ($this->pemesan($user, $p) && in_array($p->status, ['menunggu', 'dibatalkan'], true))
            || ($this->pemilik($user, $p) && $p->status === 'dibatalkan');
    }
}