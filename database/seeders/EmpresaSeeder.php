<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('empresas')->insert([
            'nombre'             => 'TecnoAndes SRL',
            'correo_electronico' => 'info@tecnoandes.bo',
            'telefono'           => '+59178001234',
            'sitio_web'          => 'https://tecnoandes.bo',
            'direccion'          => 'Calle Libertad 456, La Paz',
            'id_usuario'         => 3, // empuser
            'logo_path'          => null,
            'created_at'         => Carbon::now(),
            'updated_at'         => Carbon::now(),
        ]);
    }
}
