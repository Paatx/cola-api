<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Negocio extends Model
{
    use HasFactory;

    protected $table = 'negocios';

    protected $fillable = [
        'nombre',
        'telefono_whatsapp',
        'qr_token',
        'tiempo_espera_por_mesa',
        'config_json',
        'activo',
    ];

    protected $casts = [
        'config_json' => 'array',
        'activo' => 'boolean',
    ];

    // Relaciones
    public function usuarios()
    {
        return $this->hasMany(User::class, 'negocio_id');
    }

    public function zonas()
    {
        return $this->hasMany(Zona::class, 'negocio_id');
    }

    public function cola()
    {
        return $this->hasMany(Cola::class, 'negocio_id');
    }
}