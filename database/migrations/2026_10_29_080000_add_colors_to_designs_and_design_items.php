<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('designs', function (Blueprint $table) {
            $table->string('floor_color', 7)->default('#ffffff');
            $table->string('wall_border_color', 7)->default('#cbd5e1');
        });

        Schema::table('design_items', function (Blueprint $table) {
            $table->string('color', 7)->default('#dbeafe');
        });
    }

    public function down(): void
    {
        Schema::table('design_items', function (Blueprint $table) {
            $table->dropColumn('color');
        });

        Schema::table('designs', function (Blueprint $table) {
            $table->dropColumn(['floor_color', 'wall_border_color']);
        });
    }
};
