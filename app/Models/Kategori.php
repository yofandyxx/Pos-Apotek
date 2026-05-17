<?php

namespace App\Models; // PASTIKAN namespace-nya Models

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function obats()
    {
        return $this->hasMany(Obat::class);
    }
}