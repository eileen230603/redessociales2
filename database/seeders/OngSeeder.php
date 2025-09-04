<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OngSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ongs')->insert([
            'nombre'             => 'Manos Verdes Bolivia',
            'correo_electronico' => 'contacto@manosverdes.org',
            'telefono'           => '+59170011122',
            'sitio_web'          => 'https://manosverdes.org',
            'direccion'          => 'Av. América 123, Cochabamba',
            'descripcion'        => 'Reforestación y educación ambiental.',
            'id_usuario'         => 2, // onguser
            'logo_path'          => null,
            'created_at'         => Carbon::now(),
            'updated_at'         => Carbon::now(),
        ]);
    }
}
