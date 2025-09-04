<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invitados', function (Blueprint $table) {
            $table->id('invitado_id'); // BIGINT autoincrement
            $table->unsignedBigInteger('evento_id');

            $table->string('nombre', 100);
            $table->string('email', 120)->nullable();
            $table->string('carnet', 30)->nullable();
            $table->string('numero', 30)->nullable();
            $table->boolean('asistencia')->nullable(); // null=no responde; true/false
            $table->string('tipo_invitado', 20);
            $table->boolean('activo')->default(true);

            $table->timestamps();

            $table->foreign('evento_id')
                  ->references('evento_id')->on('eventos')
                  ->onDelete('cascade');

            $table->index('evento_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitados');
    }
};
