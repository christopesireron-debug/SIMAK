<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenganggarandanRealisasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_program_id',
        'bidang_id',
        'nama_kegiatan',
        'dana_kegiatan',
        'dana_realisasi',
        'dana_sisa',
        'tanggal',
        'keterangan',
        'deskripsi',
        'rincian_pengeluaran',
        'status',
        'file'
    ];

    protected $casts = [
        'dana_kegiatan' => 'decimal:2',
        'dana_realisasi' => 'decimal:2',
        'dana_sisa' => 'decimal:2',
        'tanggal' => 'date',
        'rincian_pengeluaran' => 'array', // Cast ke array untuk detail pengeluaran
        // 'kuitansi_files' => 'array' // Cast ke array untuk kuitansi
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

    // Getter untuk detail pengeluaran
    // Getter untuk rincian pengeluaran
    public function getRincianPengeluaranAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    // Getter untuk total pengeluaran
    public function getTotalPengeluaranAttribute()
    {
        if (empty($this->rincian_pengeluaran)) {
            return 0;
        }

        return collect($this->rincian_pengeluaran)->sum('jumlah');
    }

    // Getter untuk sisa dana
    public function getSisaDanaAttribute()
    {
        return $this->dana_kegiatan - $this->total_pengeluaran;
    }
}
