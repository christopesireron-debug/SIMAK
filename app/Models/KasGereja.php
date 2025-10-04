<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasGereja extends Model
{
    use HasFactory;
    protected $fillable = ['nama','deskripsi'];

    // Relasi ke Penganggaran (Ditambahkan)
    public function penganggarans()
    {
        return $this->hasMany(Penganggaran::class, 'kas_gereja_id');
    }
}
