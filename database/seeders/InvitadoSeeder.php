<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvitadoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('invitados')->insert([
            [
                'nombre'             => 'Laura Pérez',
                'correo_electronico' => 'laura.perez@example.com',
                'telefono'           => '+59178900011',
                'empresa'            => 'BioAndes',
                'cargo'              => 'Coordinadora',
                'id_evento'          => 1,
                'avatar_path'        => null,
                'asistencia'         => true,
                'created_at'         => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ],
            [
                'nombre'             => 'Carlos Rojas',
                'correo_electronico' => 'carlos.rojas@example.com',
                'telefono'           => '+59178900022',
                'empresa'            => 'TecnoAndes SRL',
                'cargo'              => 'Analista',
                'id_evento'          => 2,
                'avatar_path'        => null,
                'asistencia'         => false,
                'created_at'         => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ],
        ]);
    }
}
