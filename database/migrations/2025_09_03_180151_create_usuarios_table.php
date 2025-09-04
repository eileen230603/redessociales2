<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario'); // BIGINT autoincrement
            $table->string('nombre_usuario', 50)->unique();
            $table->string('correo_electronico', 100)->unique();
            $table->string('contrasena', 255);
            $table->timestamp('fecha_registro')->useCurrent();
            $table->string('tipo_usuario', 20); // 'Super admin', 'ONG', etc.
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
