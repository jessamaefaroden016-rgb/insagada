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
    Schema::create('tour_packages', function (Blueprint $table) {
        $table->id();
        $table->string('package_name');
        $table->foreignId('tourist_spot_id')->constrained('tourist_spots')->onDelete('cascade');
        $table->foreignId('guide_id')->nullable()->constrained('guides')->nullOnDelete();
        $table->decimal('price', 10, 2)->default(0);
        $table->text('description')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};
