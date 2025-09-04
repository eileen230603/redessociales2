<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsuarioSeeder::class,
            OngSeeder::class,
            EmpresaSeeder::class,
            EventoSeeder::class,
            InvitadoSeeder::class,
        ]);
    }
}
