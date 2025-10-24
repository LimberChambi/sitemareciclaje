<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInsigniasUsuarioTable extends Migration
{
    public function up()
    {
        Schema::create('insignias_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('insignia_id')->constrained('insignias')->cascadeOnDelete();
            $table->timestamp('otorgado_en')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique(['usuario_id', 'insignia_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('insignias_usuario');
    }
}
