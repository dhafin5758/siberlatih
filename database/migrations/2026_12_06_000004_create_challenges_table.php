<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('points');
            $table->text('flag_encrypted');
            $table->string('attachment_path')->nullable();
            $table->enum('status', ['draft', 'published', 'closed', 'hidden'])->default('draft');
            $table->timestamps();

            $table->index(['author_id', 'status']);
            $table->index(['category_id', 'status']);
            $table->index('updated_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenges');
    }
};
