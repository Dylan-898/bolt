<?php

namespace Database\Seeders;

use App\Models\Ambiente;
use App\Models\Rol;
use App\Models\Servicio;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = collect(['Administrador', 'Instructor', 'TIC', 'Seguridad'])
            ->mapWithKeys(fn ($n) => [$n => Rol::firstOrCreate(['nombre_rol' => $n])->id_rol]);

        // Cuentas de prueba: solo en entornos de desarrollo.
        if (app()->environment('local', 'testing')) {
            foreach ([
                ['Mateo', 'López Ávila', '1000000001', 'mlopez@sena.edu.co', 'Administrador'],
                ['María', 'Vargas', '1000000002', 'mvargas@sena.edu.co', 'Instructor'],
                ['Michael', 'Valderrama', '1000000003', 'mvalderrama@sena.edu.co', 'TIC'],
                ['Carlos', 'Ramírez', '1000000004', 'cseguridad@sena.edu.co', 'Seguridad'],
            ] as [$nombre, $apellido, $documento, $correo, $rol]) {
                Usuario::firstOrCreate(['correo' => $correo], [
                    'id_rol' => $roles[$rol], 'nombre' => $nombre, 'apellido' => $apellido,
                    'documento' => $documento, 'contrasena' => 'Bolt2026', 'estado' => 'activo',
                ]);
            }
        }

        foreach ([['401', 'Ambiente 401', 'Piso 4 - Torre A', 35], ['305', 'Ambiente 305', 'Piso 3 - Torre B', 30]] as [$num, $nom, $ubi, $cap]) {
            Ambiente::firstOrCreate(['numero' => $num], ['nombre' => $nom, 'ubicacion' => $ubi, 'capacidad' => $cap, 'estado' => 'disponible']);
        }

        foreach (['Soporte de computador', 'Mantenimiento de software', 'Soporte audiovisual', 'Apertura de ambiente'] as $nombre) {
            Servicio::firstOrCreate(['nombre_servicio' => $nombre], ['estado' => 'activo']);
        }
    }
}
