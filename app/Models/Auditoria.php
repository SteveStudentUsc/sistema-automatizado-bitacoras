<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Auditoria extends Model
{
    protected $fillable = ['bitacora_id', 'user_id', 'accion', 'detalles', 'ip'];

    public function bitacora(): BelongsTo
    {
        return $this->belongsTo(Bitacora::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
