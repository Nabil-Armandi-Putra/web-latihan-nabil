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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('category'); // yoga, pilates, zumba, etc.
            $table->string('duration'); // 30min, 60min, 90min
            $table->string('difficulty'); // beginner, intermediate, advanced, all levels
            $table->string('schedule'); // days of the week
            $table->string('icon')->nullable();
            $table->string('color')->nullable(); // for UI styling
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
