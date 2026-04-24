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
        Schema::create('tb_shapes', function (Blueprint $table) {
            $table->id();
            $table->string('shape_id'); // ID kelompok garis [cite: 4]
            $table->decimal('shape_pt_lat', 10, 8);
            $table->decimal('shape_pt_lon', 11, 8);
            $table->integer('shape_pt_sequence');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_shapes');
    }
};
