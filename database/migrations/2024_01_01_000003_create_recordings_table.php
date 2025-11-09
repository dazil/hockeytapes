<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recordings', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('file_path');
            $table->date('parsed_date')->nullable();
            $table->string('parsed_away_team')->nullable();
            $table->string('parsed_home_team')->nullable();
            $table->foreignId('nhl_game_id')->nullable()->constrained('nhl_games')->onDelete('set null');
            $table->decimal('match_confidence', 5, 2)->nullable(); // 0.00 to 100.00
            $table->string('match_method')->nullable(); // 'exact', 'date_range', 'team_only', 'manual'
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('nhl_game_id');
            $table->index('parsed_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recordings');
    }
};

