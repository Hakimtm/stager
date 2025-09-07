<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id(); // ID de l'enregistrement
            $table->string('child_name'); // Nom de l'enfant
            $table->string('child_surname'); // Prénom de l'enfant
            $table->string('registration_number');    
            $table->unsignedBigInteger('child_id'); // ID de l'enfant
            $table->string('month'); // Mois concerné
            $table->decimal('amount_paid', 8, 2)->default(0); // Montant payé
            $table->timestamps(); // created_at et updated_at automatiques
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_histories');
    }
}
