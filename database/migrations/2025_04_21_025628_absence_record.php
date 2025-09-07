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
        Schema::create('absence_record', function (Blueprint $table) {
            $table->id();
            // Either student OR teacher
            $table->foreignId('child_id')->nullable()->constrained('childs')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->onDelete('cascade');

            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late']);
            $table->text('note')->nullable();
            $table->boolean('warning')->default(false);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('absence_record');
    }
};
