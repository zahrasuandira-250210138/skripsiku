<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuans';

    protected $fillable = [
        'nama_mahasiswa',
        'nim',
        'judul',
        'deskripsi',
        'status',
        'catatan_dosen',
    ];
}
