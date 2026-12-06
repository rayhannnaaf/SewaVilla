<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Properti extends Model
{
    protected $table = 'properti';

    protected $fillable = [
        'owner_id', 'nama', 'kota', 'tipe', 'harga_malam', 'kapasitas', 'deskripsi', 'status',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'properti_id');
    }

    // properti milik satu user + jumlah pesanan (tanpa yang dibatalkan) dan pendapatan
    public static function milik(int $uid, string $status = '')
    {
        return static::where('owner_id', $uid)
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->withCount(['pemesanan as jml_pesanan' => fn ($q) => $q->where('status', '!=', 'dibatalkan')])
            ->withSum(['pemesanan as pendapatan' => fn ($q) => $q->whereIn('status', ['dikonfirmasi', 'selesai'])], 'total')
            ->latest()
            ->get();
    }
}