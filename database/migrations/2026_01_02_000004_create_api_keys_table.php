<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_keys', function (Blueprint $table) {
            $table->id();
            $table->string('name', 140);
            $table->string('key_prefix', 32);
            $table->string('key_hash', 64)->unique();
            $table->string('owner_name', 120);
            $table->string('owner_email', 160);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('environment', 24)->default('production')->index();
            $table->text('description')->nullable();
            $table->unsignedInteger('rate_limit_rpm')->default(600);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_keys');
    }
};
