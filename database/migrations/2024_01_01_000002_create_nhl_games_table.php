<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nhl_games', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('time')->nullable();
            $table->string('away_team');
            $table->integer('away_goals');
            $table->string('home_team');
            $table->integer('home_goals');
            $table->string('result')->default('Full Time'); // Can be: Full Time, Overtime, Shootout, 2OT, etc.
            $table->integer('attendance')->nullable();
            $table->integer('length')->nullable();
            $table->enum('type', ['Regular Season', 'Playoff'])->default('Regular Season');
            $table->string('season')->nullable(); // e.g., "2023-2024"
            $table->timestamps();
            
            $table->index('date');
            $table->index('away_team');
            $table->index('home_team');
            $table->index('season');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nhl_games');
    }
};

