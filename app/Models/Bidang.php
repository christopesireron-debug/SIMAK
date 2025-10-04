<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;
    protected $table = 'bidangs'; // <- tambahin ini
    protected $fillable = ['nama', 'deskripsi'];

    public function perencanaanPrograms()
    {
        return $this->hasMany(PerencanaanProgram::class, 'bidang_id');
    }
}
