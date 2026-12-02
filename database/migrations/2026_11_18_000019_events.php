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


            $table->foreignId('team_id_home')->constrained('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->integer('goals_home')->default(0);

            $table->foreignId('team_id_away')->constrained('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->integer('goals_away')->default(0);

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
