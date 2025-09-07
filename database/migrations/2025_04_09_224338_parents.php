<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
        // Schema::create('parents', function (Blueprint $table) {
        //     $table->id();  // Primary key for the 'parents' table
        //     $table->string('parents_name');
        //     $table->string('parents_surname');
        //     $table->string('parents_address');
        //     $table->integer('parents_phone'); // Changed to string for phone number
        //     $table->string('parents_email')->unique(); // Added unique constraint for email
        //     $table->timestamps();

        //     $table->index('parents_name');
        //     $table->index('parents_phone');
    //     });
    // }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parents');
    }
};