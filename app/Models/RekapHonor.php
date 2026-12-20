<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekapHonor extends Model
{
    protected $table = 'rekaps';

    protected $fillable = [
        'user_id',
        'bulan',
        'label_bulan',
        'total_jam',
        'tarif_per_jam',
        'honor',
        'status_rekap',
        'tanda_tangan_dosen',
        'ditandatangani_pada',
        'pdf_path',
        'status_tugas',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
