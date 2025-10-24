<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('basureros', function (Blueprint $table) {
            $table->string('codigo')->nullable()->unique()->after('nombre');
            $table->string('tipo')->nullable()->after('codigo');
        });
    }

    public function down()
    {
        Schema::table('basureros', function (Blueprint $table) {
            $table->dropColumn(['codigo','tipo']);
        });
    }
};
