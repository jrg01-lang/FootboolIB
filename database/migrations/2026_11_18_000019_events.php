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
            $table->integer('total_score');
            $table->integer('count_score');
            $table->timestamps();


            $table->foreignId('home_team_id')->constrained('teams');
            $table->integer('home_goals')->default(0);

            $table->foreignId('away_team_id')->constrained('teams');
            $table->integer('away_goals')->default(0);

            //Hubiera sido mas facil usar id en matchdays,
            $table->date('matchday_day_of_reference');
            $table->foreign('matchday_day_of_reference')->references('day_of_reference')->on('matchdays')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
