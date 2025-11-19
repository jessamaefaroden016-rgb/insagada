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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // tourist
        $table->foreignId('tour_package_id')->nullable()->constrained('tour_packages')->nullOnDelete();
        $table->foreignId('accommodation_id')->nullable()->constrained('accommodations')->nullOnDelete();
        $table->foreignId('guide_id')->nullable()->constrained('guides')->nullOnDelete();
        $table->date('booking_date')->nullable();
        $table->string('status')->default('pending'); // pending, confirmed, cancelled
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
