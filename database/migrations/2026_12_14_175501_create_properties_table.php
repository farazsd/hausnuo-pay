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
        Schema::create('properties', function (Blueprint $table) {
    $table->id();
    $table->string('name');           // Nuog Serene Greens
    $table->string('status');         // Ready for Move-in, Fully Leased
    $table->string('category');       // Residential, Commercial, Retail
    $table->string('city');           // Hyderabad
    $table->string('location');       // Dr. AS Rao Nagar
    $table->string('highlight');      // 240 Premium 2 & 3 BHK Apartments
    $table->json('features');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
