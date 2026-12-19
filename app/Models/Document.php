<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $table = 'documents';

    protected $fillable = ['application_id', 'jenis', 'path'];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
