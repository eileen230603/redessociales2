<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
                'nombre_usuario'     => 'admin',
                'correo_electronico' => 'admin@uni2.local',
                'contrasena'         => Hash::make('secret'),
                'fecha_registro'     => Carbon::now(),
                'tipo_usuario'       => 'Super admin',
                'activo'             => true,
                'created_at'         => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ],
            [
                'nombre_usuario'     => 'onguser',
                'correo_electronico' => 'ong@uni2.local',
                'contrasena'         => Hash::make('secret'),
                'fecha_registro'     => Carbon::now(),
                'tipo_usuario'       => 'ONG',
                'activo'             => true,
                'created_at'         => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ],
            [
                'nombre_usuario'     => 'empuser',
                'correo_electronico' => 'empresa@uni2.local',
                'contrasena'         => Hash::make('secret'),
                'fecha_registro'     => Carbon::now(),
                'tipo_usuario'       => 'Empresa',
                'activo'             => true,
                'created_at'         => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ],
        ]);
    }
}
