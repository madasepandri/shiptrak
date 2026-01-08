<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('boat_tilts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained()->onDelete('cascade');
            $table->decimal('roll', 6, 2);       // Kemiringan kiri-kanan (degrees)
            $table->decimal('pitch', 6, 2);      // Kemiringan depan-belakang (degrees)
            $table->decimal('yaw', 6, 2);        // Rotasi horizontal (degrees)
            $table->decimal('acc_x', 8, 4);      // Accelerometer X
            $table->decimal('acc_y', 8, 4);      // Accelerometer Y
            $table->decimal('acc_z', 8, 4);      // Accelerometer Z
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index(['boat_id', 'recorded_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boat_tilts');
    }
};
