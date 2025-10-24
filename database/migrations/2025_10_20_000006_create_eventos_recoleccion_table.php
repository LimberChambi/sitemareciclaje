<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventosRecoleccionTable extends Migration
{
    public function up()
    {
        Schema::create('eventos_recoleccion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contenedor_id')->constrained('contenedores')->cascadeOnDelete();
            $table->foreignId('recolectado_por_id')->nullable()->constrained('recolectores_externos')->nullOnDelete();
            $table->integer('peso_kg')->nullable();
            $table->integer('cantidad_items')->nullable();
            $table->json('notas')->nullable();
            $table->timestamp('recogido_en')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('eventos_recoleccion');
    }
}
