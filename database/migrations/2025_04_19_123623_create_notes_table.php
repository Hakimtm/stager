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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
    
            $table->foreignId('child_id')->constrained('childs')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->decimal('note', 5, 2);
    
            $table->string('period', 20); // ex: "الدورة الأولى"
            $table->string('year', 9);    // ex: "2024-2025"
    
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->onDelete('set null');
    
            $table->timestamps(); // includes created_at and updated_at
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
