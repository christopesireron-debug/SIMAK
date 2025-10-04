<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NamaProgram extends Model
{
    use HasFactory;
    protected $fillable = ['nama', 'deskripsi'];

    public function perencanaanPrograms()
    {
        return $this->hasMany(PerencanaanProgram::class, 'nama_program_id');
    }

    // Relasi ke Bidang (jika ada)
    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    // Relasi ke PenganggarandanRealisasi
    public function penganggaranRealisasi()
    {
        return $this->hasMany(PenganggarandanRealisasi::class, 'nama_program_id');
    }
}
