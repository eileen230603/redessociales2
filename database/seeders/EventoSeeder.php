<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('eventos')->insert([
            [
                'nombre_evento' => 'Jornada de Reforestación',
                'fecha'         => Carbon::now()->addDays(10)->toDateString(),
                'hora'          => '09:00',
                'ubicacion'     => 'Parque Tunari',
                'descripcion'   => 'Plantación de 1000 árboles.',
                'id_ong'        => 1,
                'id_empresa'    => null,
                'imagen_path'   => null,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'nombre_evento' => 'Feria de Tecnología Sostenible',
                'fecha'         => Carbon::now()->addDays(20)->toDateString(),
                'hora'          => '10:00',
                'ubicacion'     => 'Campo Ferial Chuquiago Marka',
                'descripcion'   => 'Innovación y sustentabilidad.',
                'id_ong'        => 1,
                'id_empresa'    => 1,
                'imagen_path'   => null,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
        ]);
    }
}
