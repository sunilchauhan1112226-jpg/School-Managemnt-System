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
        Schema::create('accountreq', function (Blueprint $table) {
            $table->id();
            $table->string('FirstName', 60);
            $table->string('LastName', 60);
            $table->string('studentId', 40);
            $table->string('email', 90);
            $table->string('grade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accountreqs');
    }
};
