<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_statuses';

    protected $fillable = [
        'pengajuan_id',
        'status_sebelumnya',
        'status_baru',
        'catatan_dosen',
    ];

    // Setiap riwayat terhubung dengan satu pengajuan
    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
