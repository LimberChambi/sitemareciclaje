<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSnapshotLideresTable extends Migration
{
    public function up()
    {
        Schema::create('snapshot_lideres', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_snapshot')->index();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->integer('puntos')->default(0);
            $table->integer('posicion')->nullable();
            $table->timestamps();
            $table->unique(['fecha_snapshot', 'usuario_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('snapshot_lideres');
    }
}
