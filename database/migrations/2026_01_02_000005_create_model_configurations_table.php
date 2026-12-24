<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('model_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 140);
            $table->foreignId('ai_model_id')->constrained('ai_models')->cascadeOnDelete();
            $table->foreignId('api_endpoint_id')->nullable()->constrained('api_endpoints')->nullOnDelete();
            $table->unsignedInteger('revision')->default(1);
            $table->decimal('temperature', 3, 2)->default(0.20);
            $table->decimal('top_p', 3, 2)->default(0.90);
            $table->unsignedInteger('max_tokens')->default(2048);
            $table->unsignedInteger('timeout_ms')->default(15000);
            $table->unsignedTinyInteger('retry_attempts')->default(2);
            $table->json('extra_params')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_configurations');
    }
};
