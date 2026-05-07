<?php

namespace Database\Seeders;

use App\Models\Negocio;
use App\Models\Zona;
use App\Models\Cola;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Crear un negocio de prueba
        $negocio = Negocio::create([
            'nombre' => 'El Rincon del Teide',
            'telefono_whatsapp' => '+34922123456',
            'qr_token' => 'rincon-teide-abc123',
            'tiempo_espera_por_mesa' => 20,
            'activo' => true,
        ]);

        // Crear dos zonas
        $terraza = Zona::create([
            'negocio_id' => $negocio->id,
            'nombre' => 'Terraza',
            'activa' => true,
        ]);

        $interior = Zona::create([
            'negocio_id' => $negocio->id,
            'nombre' => 'Interior',
            'activa' => true,
        ]);

        // Crear entradas en la cola
        Cola::create([
            'negocio_id' => $negocio->id,
            'zona_id' => $terraza->id,
            'nombre' => 'Maria Gonzalez',
            'telefono' => '+34612345678',
            'num_personas' => 4,
            'estado' => 'esperando',
            'posicion' => 1,
            'tiempo_espera_estimado' => 15,
        ]);

        Cola::create([
            'negocio_id' => $negocio->id,
            'zona_id' => $interior->id,
            'nombre' => 'Javier Romero',
            'telefono' => '+34687123456',
            'num_personas' => 2,
            'estado' => 'esperando',
            'posicion' => 2,
            'tiempo_espera_estimado' => 25,
        ]);

       \App\Models\User::create([
    'name' => 'Lucia Castro',
    'email' => 'admin@cola.test',
    'password' => bcrypt('password123'),
    'negocio_id' => $negocio->id,
    'rol' => 'admin',
]); 

        $this->command->info('Demo creada: 1 negocio, 2 zonas, 2 entradas en cola');
    }
}