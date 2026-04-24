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
        Schema::create('tb_stop_times', function (Blueprint $table) {
            $table->id();
            $table->string('trip_id'); // [cite: 386]
            $table->string('stop_id'); // [cite: 393]
            $table->integer('stop_sequence'); // 
            $table->timestamps();

            // Indexing untuk mempercepat pencarian Dijkstra
            $table->index(['trip_id', 'stop_sequence']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_stop_times');
    }
};
