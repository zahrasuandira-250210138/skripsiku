<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    protected $fillable = [
        'user_id',
        'nama_mahasiswa',
        'nim',
        'judul',
        'deskripsi',
        'status',
        'catatan_dosen',
    ];

    // Setiap pengajuan dimiliki oleh satu pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
