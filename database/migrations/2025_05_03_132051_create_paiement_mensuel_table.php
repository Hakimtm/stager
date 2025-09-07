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
   

    Schema::create('paiement_mensuel', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('child_id');
        $table->string('child_name');
        $table->string('child_surname')->nullable();
        $table->string('parent_name')->nullable();
        $table->string('parent_surname')->nullable();
        $table->string('registration_number')->nullable();
        $table->string('phone')->nullable();
        $table->string('image'); // ← image peut être optionnelle
        $table->string('Month'); // Ex: 2025-05
        $table->string('status')->default('unpaid');
        $table->boolean('Paiement')->default(0);
        $table->timestamp('mois_traite')->nullable();
        $table->timestamps();
    });

}
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiement_mensuel');
    }
};
