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
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('child_id');  // This will reference the 'id' column in the inscriptions table
            $table->foreign('child_id')->references('id')->on('listfinal')->onDelete('cascade');
            $table->string('name_child');
            $table->string('surname_child');
            $table->string('group');  // Correct method name
            $table->string('Educational_level');
            $table->string('email_child')->nullable();
            $table->string('registration_number');
            $table->timestamps();
        });
    }
        
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
