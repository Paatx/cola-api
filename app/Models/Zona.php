<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zona extends Model
{
    use HasFactory;

    protected $table = 'zonas';
S
    protected $fillable = [
        'negocio_id',
        'nombre',
        'activa',
    ];

    protected $casts = [
        'activa' => 'boolean',
    ];

    // Relaciones
    public function negocio()
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function entradasCola()
    {
        return $this->hasMany(Cola::class, 'zona_id');
    }
}