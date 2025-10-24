<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsuarioRetosTable extends Migration
{
    public function up()
    {
        Schema::create('usuario_retos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reto_id')->constrained('retos')->cascadeOnDelete();
            $table->string('estado')->default('en_progreso');
            $table->integer('progreso')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique(['usuario_id', 'reto_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuario_retos');
    }
}
