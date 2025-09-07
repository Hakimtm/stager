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
        Schema::create('waiting_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained(table: "childs")->onDelete('cascade');
            $table->boolean('paid')->default(false);
            $table->timestamp('added_at')->nullable();
            $table->string('Educational_level'); // this line must exist
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waiting_list');
    }
};
