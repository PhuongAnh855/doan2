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
    Schema::create('designs', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->decimal('room_width', 8, 2)->default(5.00);
        $table->decimal('room_length', 8, 2)->default(5.00);
        $table->decimal('total_cost', 15, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};
