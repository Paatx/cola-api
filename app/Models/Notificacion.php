<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    use HasFactory;

    protected $table = 'notificaciones';

    protected $fillable = [
        'cola_id',
        'tipo',
        'mensaje',
        'estado',
        'respuesta_proveedor',
        'enviado_en',
    ];

    protected $casts = [
        'respuesta_proveedor' => 'array',
        'enviado_en' => 'datetime',
    ];

    // Relaciones
    public function cola()
    {
        return $this->belongsTo(Cola::class, 'cola_id');
    }
}