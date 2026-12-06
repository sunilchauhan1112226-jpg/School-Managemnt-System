<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('results', function (Blueprint $table) {
            // Drop the single-subject specific columns
            $table->dropColumn(['subject', 'obtained_marks', 'total_marks', 'grade_letter']);

            // Add a JSON column to hold all 7 subjects
            $table->json('subjects')->nullable()->after('exam_name');
        });
    }

    public function down(): void
    {
        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn('subjects');
            $table->string('subject')->nullable();
            $table->integer('obtained_marks')->nullable();
            $table->integer('total_marks')->nullable();
            $table->string('grade_letter')->nullable();
        });
    }
};
