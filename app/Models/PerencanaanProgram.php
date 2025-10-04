<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerencanaanProgram extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_program_id',
        'bidang_id',
        'latar_belakang',
        'tujuan',
        'kegiatan',
        'sasaran',
        'waktu',
        'anggaran',
        'penanggung_jawab',
        'keterangan',
        'status'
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

    // Accessor for nama_program
    // public function getNamaProgramAttribute()
    // {
    //     return $this->namaProgram->nama ?? 'N/A';
    // }

    // // Accessor for bidang name
    // public function getBidangAttribute()
    // {
    //     return $this->bidang->nama ?? 'N/A';
    // }
}


