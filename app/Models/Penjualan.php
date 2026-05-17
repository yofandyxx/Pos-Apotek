<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'total_harga',
        'bayar',
        'kembalian',
        'tanggal_penjualan'
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penjualanDetails()
    {
        return $this->hasMany(PenjualanDetail::class);
    }
}