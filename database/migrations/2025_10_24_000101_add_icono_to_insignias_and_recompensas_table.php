<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('insignias') && !Schema::hasColumn('insignias', 'icono')) {
            Schema::table('insignias', function (Blueprint $table) {
                $table->string('icono', 255)->nullable()->after('descripcion');
            });
        }
        if (Schema::hasTable('recompensas') && !Schema::hasColumn('recompensas', 'icono')) {
            Schema::table('recompensas', function (Blueprint $table) {
                $table->string('icono', 255)->nullable()->after('descripcion');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('insignias') && Schema::hasColumn('insignias', 'icono')) {
            Schema::table('insignias', function (Blueprint $table) {
                $table->dropColumn('icono');
            });
        }
        if (Schema::hasTable('recompensas') && Schema::hasColumn('recompensas', 'icono')) {
            Schema::table('recompensas', function (Blueprint $table) {
                $table->dropColumn('icono');
            });
        }
    }
};
