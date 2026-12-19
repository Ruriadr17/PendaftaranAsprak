<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    protected $table = 'lowongan';
    protected $fillable = ['dosen_id', 'jurusan_id', 'matkul', 'kuota', 'syarat', 'tutup_pada', 'ditutup', 'wa_seleksi_link', 'wa_asprak_link'];
    protected $casts = ['tutup_pada' => 'date', 'ditutup' => 'boolean'];

    public function dosen()   { return $this->belongsTo(User::class, 'dosen_id'); }
    public function jurusan() { return $this->belongsTo(Jurusan::class); }

    public function scopeDibuka($q)
    {
        return $q->where('ditutup', false)->whereDate('tutup_pada', '>=', today());
    }

    public function getIsDibukaAttribute(): bool
    {
        return !$this->ditutup && $this->tutup_pada->gte(today());
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
