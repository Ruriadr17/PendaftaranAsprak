<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bap extends Model
{
    // Jika migrasi tim ternyata pakai nama tabel "bap" (bukan "baps"), uncomment baris di bawah:
    // protected $table = 'bap';

    protected $fillable = [
        'application_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'materi',
        'durasi_jam',
        'status',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'application_id');
    }
}
