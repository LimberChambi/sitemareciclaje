<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddPuntosToUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'puntos')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('puntos')->default(0)->after('remember_token')->index();
            });

            // Si existe la tabla perfiles, copiar puntos actuales
            if (Schema::hasTable('perfiles')) {
                $perfiles = DB::table('perfiles')->select('usuario_id','puntos')->get();
                foreach ($perfiles as $p) {
                    DB::table('users')->where('id', $p->usuario_id)->update(['puntos' => $p->puntos]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('users', 'puntos')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('puntos');
            });
        }
    }
}
