<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecyclingSystemTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Perfiles extendidos de usuario
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('display_name')->nullable();
            $table->string('phone')->nullable();
            $table->integer('points')->default(0)->index();
            $table->json('preferences')->nullable();
            $table->timestamps();
        });

        // Basureros / contenedores (pueden ser físicos con localización)
        Schema::create('recycling_bins', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // identificador del contenedor
            $table->string('type')->nullable(); // vidrio, plastico, organico, mixto
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('address')->nullable();
            $table->string('status')->default('active'); // active, maintenance, full, disabled
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // Dispositivos / sensores conectados a basureros o vehículos externos
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recycling_bin_id')->nullable()->constrained('recycling_bins')->nullOnDelete();
            $table->string('uuid')->unique();
            $table->string('model')->nullable();
            $table->string('firmware_version')->nullable();
            $table->string('status')->default('online');
            $table->json('capabilities')->nullable();
            $table->timestamps();
        });

        // Lecturas de sensor o eventos enviados por dispositivos
        Schema::create('sensor_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->string('type')->nullable(); // fill_level, weight, temp, etc
            $table->json('payload')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamp('recorded_at')->nullable();
            $table->timestamps();
        });

        // Eventos de recolección realizados por coleccionistas/vehículos externos
        Schema::create('collection_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recycling_bin_id')->constrained()->cascadeOnDelete();
            $table->foreignId('collected_by_id')->nullable()->constrained('external_collectors')->nullOnDelete();
            $table->integer('weight_kg')->nullable();
            $table->integer('items_count')->nullable();
            $table->json('notes')->nullable();
            $table->timestamp('collected_at')->nullable();
            $table->timestamps();
        });

        // Actores externos (basureros, empresas de recolección, camiones)
        Schema::create('external_collectors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->nullable(); // company, truck, operator
            $table->string('contact')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // Transacciones de puntos (gamificación)
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('points');
            $table->string('reason')->nullable(); // e.g., deposit, challenge_complete, referral
            $table->json('meta')->nullable();
            $table->timestamp('happened_at')->useCurrent();
            $table->timestamps();
        });

        // Retos / misiones gamificadas
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('points_reward')->default(0);
            $table->json('rules')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });

        // Relación usuario - retos (estado)
        Schema::create('user_challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('in_progress'); // in_progress, completed, failed
            $table->integer('progress')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'challenge_id']);
        });

        // Recompensas canjeables
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('cost_points')->default(0);
            $table->integer('stock')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // Recompensas obtenidas por usuario
        Schema::create('user_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_id')->constrained()->cascadeOnDelete();
            $table->timestamp('redeemed_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // Log de acciones relevantes (auditoría simple)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // Badges / insignias
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('criteria')->nullable();
            $table->timestamps();
        });

        // Insignias otorgadas a usuarios
        Schema::create('user_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->timestamp('awarded_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'badge_id']);
        });

        // Tabla simple de ranking por día para facilitar líderes (opcional)
        Schema::create('leaderboard_snapshots', function (Blueprint $table) {
            $table->id();
            $table->date('snapshot_date')->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('points')->default(0);
            $table->integer('rank')->nullable();
            $table->timestamps();
            $table->unique(['snapshot_date', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leaderboard_snapshots');
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('user_rewards');
        Schema::dropIfExists('rewards');
        Schema::dropIfExists('user_challenges');
        Schema::dropIfExists('challenges');
        Schema::dropIfExists('point_transactions');
        Schema::dropIfExists('external_collectors');
        Schema::dropIfExists('collection_events');
        Schema::dropIfExists('sensor_readings');
        Schema::dropIfExists('devices');
        Schema::dropIfExists('recycling_bins');
        Schema::dropIfExists('profiles');
    }
}
