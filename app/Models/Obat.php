<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_obat',
        'nama_obat', 
        'kategori_id',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'expired_date',
        'keterangan',
        'satuan'
    ];

    protected $casts = [
        'expired_date' => 'date',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penjualanDetails()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

    public function getStokStatusAttribute()
    {
        if ($this->stok <= 0) {
            return 'danger';
        } elseif ($this->stok <= $this->stok_minimum) {
            return 'warning';
        } else {
            return 'success';
        }
    }
}