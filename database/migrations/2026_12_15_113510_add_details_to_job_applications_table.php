<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('resume_path');
            $table->string('qualification')->nullable()->after('photo_path');
            $table->string('current_ctc')->nullable()->after('qualification');
            $table->string('expected_ctc')->nullable()->after('current_ctc');
            $table->boolean('has_two_wheeler')->default(false)->after('expected_ctc');
            $table->boolean('has_driving_license')->default(false)->after('has_two_wheeler');
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'qualification', 'current_ctc', 'expected_ctc', 'has_two_wheeler', 'has_driving_license']);
        });
    }
};