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
        Schema::create('assignment_submissions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('job_application_id')->constrained()->onDelete('cascade');
    $table->string('token')->unique(); // magic link token
    $table->timestamp('token_expires_at')->nullable();
    $table->timestamp('submitted_at')->nullable();
    $table->json('answers')->nullable(); // {question_id: answer}
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
    }
};
