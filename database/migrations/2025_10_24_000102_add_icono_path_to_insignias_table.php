<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('insignias') && !Schema::hasColumn('insignias', 'icono_path')) {
            Schema::table('insignias', function (Blueprint $table) {
                $table->string('icono_path', 255)->nullable()->after('icono');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('insignias') && Schema::hasColumn('insignias', 'icono_path')) {
            Schema::table('insignias', function (Blueprint $table) {
                $table->dropColumn('icono_path');
            });
        }
    }
};
