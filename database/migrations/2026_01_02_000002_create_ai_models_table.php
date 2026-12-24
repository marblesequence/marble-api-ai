<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_models', function (Blueprint $table) {
            $table->id();
            $table->string('name', 140);
            $table->string('slug', 140)->unique();
            $table->string('version', 40)->default('v1.0.0');
            $table->string('category', 24)->default('llm')->index();
            $table->string('owner', 120);
            $table->unsignedInteger('context_window')->default(32000);
            $table->string('proposed_runtime', 120)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 24)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_models');
    }
};
