<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoriTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('histori', function (Blueprint $table) {
            $table->id();
            $table->string('child_name');
            $table->string('child_surname');
            $table->string('parents_name');
            $table->string('parents_surname');
            $table->date('date_registration')->nullable();
            $table->date('date_payment')->nullable();
            $table->string('child_email');
            $table->string('password');
            $table->string('Educational_level');
            $table->string('registration_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ListFinal');
    }
}
