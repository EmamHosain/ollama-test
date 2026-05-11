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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('title')->nullable();

            // Better for large RAG content
            $table->longText('content');

            // Each chunk embedding
            $table->longText('embedding');

            // NEW: important for RAG scaling
            $table->string('source')->nullable(); // e.g. website, seeder, pdf
            $table->string('type')->nullable();   // about, service, faq, blog

            $table->integer('chunk_index')->nullable(); // chunk order

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
