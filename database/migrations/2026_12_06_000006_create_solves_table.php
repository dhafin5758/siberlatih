<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('challenge_id')->constrained()->restrictOnDelete();
            $table->timestamp('solved_at')->useCurrent();
            $table->unsignedInteger('points_awarded');
            $table->unique(['user_id', 'challenge_id']);
            $table->index('solved_at');
            $table->index('challenge_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solves');
    }
};
