<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penganggaran extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_program_id',
        'bidang_id',
        'kas_gereja_id', // Ditambahkan
        'anggaran',
        'status',
    ];

    // Relasi ke NamaProgram
    public function namaProgram()
    {
        return $this->belongsTo(NamaProgram::class, 'nama_program_id');
    }

    // Relasi ke Bidang
    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }
    // Relasi ke KasGereja (Ditambahkan)
    public function kasGereja()
    {
        return $this->belongsTo(KasGereja::class, 'kas_gereja_id');
    }
}
