<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books_pulses', function (Blueprint $table) {
            $table->id();
            $table->string('month');
            $table->decimal('cash', 12, 2)->default(0);
            $table->decimal('unpaid', 12, 2)->default(0);
            $table->text('question')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books_pulses');
    }
};
