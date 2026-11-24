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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->time('hour');
            //Por si acaso le meto default
            $table->integer('total_score')->default(0);
            $table->integer('count_score')->default(0);
            $table->timestamps();


            $table->foreignId('home_team_id')->constrained('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->integer('home_goals')->default(0);

            $table->foreignId('away_team_id')->constrained('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->integer('away_goals')->default(0);

            $table->date('matchday_day_of_reference');
            $table->foreignId('matchday_id')->constrained()->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
