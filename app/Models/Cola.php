<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cola extends Model
{
    use HasFactory;

    protected $table = 'cola';

    protected $fillable = [
        'negocio_id',
        'zona_id',
        'nombre',
        'telefono',
        'num_personas',
        'estado',
        'posicion',
        'tiempo_espera_estimado',
        'avisado_en',
        'finalizado_en',
    ];

    protected $casts = [
        'avisado_en' => 'datetime',
        'finalizado_en' => 'datetime',
    ];

    // Relaciones
    public function negocio()
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function zona()
    {
        return $this->belongsTo(Zona::class, 'zona_id');
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class, 'cola_id');
    }
}