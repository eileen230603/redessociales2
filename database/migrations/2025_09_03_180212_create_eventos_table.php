<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id('evento_id'); // BIGINT autoincrement
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            $table->dateTime('f_inicio');
            $table->dateTime('f_final')->nullable();
            $table->string('locacion', 250)->nullable();

            // Relación con ONGs: eventos.ong_id -> ongs.id_usuario
            $table->unsignedBigInteger('ong_id');
            $table->string('tipo_evento', 100)->nullable();

            $table->timestamps();

            $table->foreign('ong_id')
                  ->references('id_usuario')->on('ongs')
                  ->onDelete('restrict'); // o ->cascadeOnDelete() si quieres borrado en cascada

            $table->index('ong_id');
            $table->index('f_inicio');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
