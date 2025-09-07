<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute la migration.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('childs', function (Blueprint $table) {
            $table->id(); 
            $table->string('child_name');
            $table->string('child_surname');
            $table->date('child_birthdate');
            $table->string('child_address');  
            $table->string('child_email')->nullable();   
            $table->string('Educational_level'); 
            $table->date('date_registration');
            $table->string('imager');    
            $table->string('Group');    
            $table->string('registration_number')->unique();    
            $table->string('parents_name');
            $table->string('parents_surname');
            $table->string('parents_address');
            $table->string('parents_phone'); // Changed to string for phone number
            $table->string('parents_email')->nullable()->unique(); // Added unique constraint for email

            $table->timestamps(); 
        });
    }

    /**
     * Annule la migration.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('childs');  
    }
};