<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ongs', function (Blueprint $table) {
            if (!Schema::hasColumn('ongs', 'logo')) {
                $table->string('logo')->nullable()->after('sitio_web'); // ruta en storage
            }
        });

        Schema::table('empresas', function (Blueprint $table) {
            if (!Schema::hasColumn('empresas', 'logo')) {
                $table->string('logo')->nullable()->after('sitio_web');
            }
        });

        Schema::table('eventos', function (Blueprint $table) {
            if (!Schema::hasColumn('eventos', 'banner')) {
                $table->string('banner')->nullable()->after('lugar'); // imagen del evento
            }
        });
    }

    public function down(): void
    {
        Schema::table('ongs', function (Blueprint $table) {
            if (Schema::hasColumn('ongs', 'logo')) $table->dropColumn('logo');
        });
        Schema::table('empresas', function (Blueprint $table) {
            if (Schema::hasColumn('empresas', 'logo')) $table->dropColumn('logo');
        });
        Schema::table('eventos', function (Blueprint $table) {
            if (Schema::hasColumn('eventos', 'banner')) $table->dropColumn('banner');
        });
    }
};
