<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransaccionesPuntosTable extends Migration
{
    public function up()
    {
        Schema::create('transacciones_puntos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->integer('puntos');
            $table->string('motivo')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('ocurrio_en')->useCurrent();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transacciones_puntos');
    }
}
