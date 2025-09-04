<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ONGS
        Schema::table('ongs', function (Blueprint $table) {
            if (Schema::hasColumn('ongs', 'correo') && !Schema::hasColumn('ongs', 'correo_electronico')) {
                $table->renameColumn('correo', 'correo_electronico');
            }
            if (!Schema::hasColumn('ongs', 'pais_telefono')) {
                $table->string('pais_telefono', 5)->nullable();
            }
            if (!Schema::hasColumn('ongs', 'logo_path')) {
                $table->string('logo_path', 255)->nullable();
            }
        });

        // EMPRESAS
        Schema::table('empresas', function (Blueprint $table) {
            if (Schema::hasColumn('empresas', 'correo') && !Schema::hasColumn('empresas', 'correo_electronico')) {
                $table->renameColumn('correo', 'correo_electronico');
            }
            if (!Schema::hasColumn('empresas', 'pais_telefono')) {
                $table->string('pais_telefono', 5)->nullable();
            }
            if (!Schema::hasColumn('empresas', 'logo_path')) {
                $table->string('logo_path', 255)->nullable();
            }
        });

        // EVENTOS
        Schema::table('eventos', function (Blueprint $table) {
            if (!Schema::hasColumn('eventos', 'banner_path')) {
                $table->string('banner_path', 255)->nullable();
            }
            // Solo crea pais_telefono si manejas telefono_contacto en tu esquema
            if (!Schema::hasColumn('eventos', 'pais_telefono') && Schema::hasColumn('eventos', 'telefono_contacto')) {
                $table->string('pais_telefono', 5)->nullable();
            }
        });

        // INVITADOS
        Schema::table('invitados', function (Blueprint $table) {
            if (Schema::hasColumn('invitados', 'correo') && !Schema::hasColumn('invitados', 'correo_electronico')) {
                $table->renameColumn('correo', 'correo_electronico');
            }
            if (!Schema::hasColumn('invitados', 'pais_telefono')) {
                $table->string('pais_telefono', 5)->nullable();
            }
        });
    }

    public function down(): void
    {
        // intencionalmente vacío
    }
};
