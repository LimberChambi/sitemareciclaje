<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDispositivosTable extends Migration
{
    public function up()
    {
        Schema::create('dispositivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contenedor_id')->nullable()->constrained('contenedores')->nullOnDelete();
            $table->string('uuid')->unique();
            $table->string('modelo')->nullable();
            $table->string('firmware')->nullable();
            $table->string('estado')->default('en_linea');
            $table->json('capabilities')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dispositivos');
    }
}
