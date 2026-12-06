<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('writeups', function (Blueprint $table) {
            $table->foreignId('solve_id')->primary()->constrained()->restrictOnDelete();
            $table->longText('content');
            $table->enum('status', ['submitted', 'needs_revision', 'accepted'])->default('submitted');
            $table->text('feedback')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('writeups');
    }
};
