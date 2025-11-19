<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('accommodations', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('type')->nullable(); // hotel, lodge, homestay
        $table->integer('available_rooms')->default(0);
        $table->decimal('price_per_night', 10, 2)->default(0);
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accommodations');
    }
};
