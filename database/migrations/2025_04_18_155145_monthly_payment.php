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
        Schema::create('monthly_payment', function (Blueprint $table) {
            $table->id();
            $table->string('child_id')->unique();
            $table->string('child_name');
            $table->string('child_surname');
            $table->string('parent_name');
            $table->string('parent_surname');
            $table->string('image'); // ← image peut être optionnelle
            $table->string('phone');    // ← meilleur en string que integer
            $table->string('registration_number');    
            $table->string('Paiement');           // ← peut être renommé "payment_status"
            $table->string('status');
            $table->string('Month');
            $table->string('mois_traite')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_payment');
    }
};
