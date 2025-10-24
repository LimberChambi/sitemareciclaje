<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('evidences', function (Blueprint $table) {
            $table->string('material')->nullable()->after('tipo_basura');
            $table->decimal('cantidad_kg', 8, 2)->nullable()->after('material');
        });
    }

    public function down()
    {
        Schema::table('evidences', function (Blueprint $table) {
            $table->dropColumn(['material','cantidad_kg']);
        });
    }
};
