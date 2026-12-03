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
    Schema::create('design_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('design_id')->constrained()->onDelete('cascade');
        $table->foreignId('furniture_item_id')->constrained()->onDelete('cascade');
        $table->decimal('pos_x', 8, 2);
        $table->decimal('pos_y', 8, 2);
        $table->decimal('rotation', 8, 2)->default(0);
        $table->integer('quantity')->default(1);
        $table->decimal('price_at_design', 15, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('design_items');
    }
};
