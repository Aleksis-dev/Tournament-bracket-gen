<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('t_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignWith("tournament");
            $table->text("team_a");
            $table->text("team_b");
            $table->integer("score_a")->default(0);
            $table->integer("score_b")->default(0);
            $table->integer("round")->default(1);
            $table->text("winner")->nullable();
            $table->text("loser")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_matches');
    }
};
