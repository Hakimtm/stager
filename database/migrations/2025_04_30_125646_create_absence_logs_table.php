<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absenceHistorique', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('absence_id')->nullable();
            $table->unsignedBigInteger('child_id')->nullable();   // تم إضافته
            $table->unsignedBigInteger('teacher_id')->nullable(); // تم إضافته
            $table->string('operation'); // insert, update, delete
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->timestamp('performed_at')->useCurrent();
            // $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absenceHistorique');
    }
};
