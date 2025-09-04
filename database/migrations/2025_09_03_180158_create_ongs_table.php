<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ongs', function (Blueprint $table) {
            // PK y FK al mismo tiempo (apunta a usuarios.id_usuario)
            $table->unsignedBigInteger('id_usuario')->primary();

            $table->string('nombre_ong', 100);
            $table->string('NIT', 20)->nullable()->unique();
            $table->string('direccion', 200)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('sitio_web', 200)->nullable();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->foreign('id_usuario')
                  ->references('id_usuario')->on('usuarios')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ongs');
    }
};
