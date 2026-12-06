<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'properti_id', 'user_id', 'check_in', 'check_out', 'tamu', 'total', 'status',
    ];

    public const STATUS = [
        'menunggu' => 'Menunggu',
        'dikonfirmasi' => 'Dikonfirmasi',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public function properti()
    {
        return $this->belongsTo(Properti::class, 'properti_id');
    }

    public function pemesan()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // pesanan yang saya buat, atau pesanan yang masuk ke properti saya
    public function scopeTerkait(Builder $query, int $uid): Builder
    {
        return $query->where(function ($w) use ($uid) {
            $w->where('user_id', $uid)
                ->orWhereHas('properti', fn ($p) => $p->where('owner_id', $uid));
        });
    }

    public function getMalamAttribute(): int
    {
        return (int) round(Carbon::parse($this->check_in)->diffInDays(Carbon::parse($this->check_out)));
    }

    public function getCheckInLabelAttribute(): string
    {
        return Carbon::parse($this->check_in)->translatedFormat('j M');
    }

    public function getCheckOutLabelAttribute(): string
    {
        return Carbon::parse($this->check_out)->translatedFormat('j M');
    }

    // pesanan terkonfirmasi yang check-out-nya sudah lewat otomatis selesai
    public static function selesaikanYangLewat(): void
    {
        static::where('status', 'dikonfirmasi')
            ->where('check_out', '<', today()->toDateString())
            ->update(['status' => 'selesai']);
    }
}