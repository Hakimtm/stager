<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateListFinalTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ListFinal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained(table: "childs")->onDelete('cascade');
            $table->string('child_name');
            $table->string('child_surname');
            $table->string('parents_name');
            $table->string('parents_surname');
            $table->date('date_registration')->nullable();
            $table->date('date_payment')->nullable();
            $table->string('child_email')->nullable();
            $table->string('password');
            $table->string('Educational_level');
            $table->string('registration_number');
            $table->string('Group');
            $table->string('imager');
            $table->string('parents_phone');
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
