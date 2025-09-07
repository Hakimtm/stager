<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeacherModelsTable extends Migration
{
    public function up()
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('imager');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone_number')->nullable();
            $table->string('address')->nullable();
            $table->string('subject'); // Matière enseignée
            $table->string('level'); // Niveau d'enseignement
            $table->string('password'); // Niveau d'enseignement
            $table->date('hire_date'); // Date d'embauche
            $table->string('status')->default('actif'); // actif, en congé, etc.
            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('teachers');
    }
}
