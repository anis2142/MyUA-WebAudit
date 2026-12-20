<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_scores', function (Blueprint $table) {
            $table->id();

            $table->foreignId('audit_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('category');
            $table->unsignedTinyInteger('score_1');
            $table->unsignedTinyInteger('score_2');
            $table->unsignedTinyInteger('score_3');
            $table->decimal('average_score', 4, 2)->default(0);
            $table->text('notes')->nullable();

            $table->unique(['audit_id', 'category']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_scores');
    }
};