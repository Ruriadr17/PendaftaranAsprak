<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    protected $table = 'applications';

    protected $fillable = [
        'user_id', 'lowongan_id', 'ipk', 'nilai_matkul', 'status',
        'catatan_revisi', 'praktik_mengajar', 'no_hp', 'no_rekening',
        'mulai', 'selesai', 'nomor_sertifikat', 'sertifikat_path',
    ];

    protected $casts = [
        'ipk' => 'decimal:2',
        'mulai' => 'date',
        'selesai' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function dokumen(string $jenis): ?Document
    {
        return $this->documents->firstWhere('jenis', $jenis);
    }

    public function getTahapAttribute(): int
    {
        return match ($this->status) {
            'diajukan', 'revisi' => 2,
            'diteruskan'         => 3,
            default              => 4,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diajukan'   => 'Diperiksa lab',
            'revisi'     => 'Perlu revisi',
            'diteruskan' => 'Seleksi berlangsung',
            'ditolak'    => 'Ditolak',
            default      => 'Diterima',
        };
    }

   public function getStatusWarnaAttribute(): string
    {
        return match ($this->status) {
            'diajukan', 'diteruskan' => 'primary',
            'revisi'                 => 'warning',
            'ditolak'                => 'danger',
            default                  => 'success',
        };
    }
}
