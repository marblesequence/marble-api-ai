<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('plan_key', 32);
            $table->string('plan_name', 120);
            $table->string('billing_interval', 16)->default('monthly');
            $table->unsignedInteger('amount_cents')->default(0);
            $table->string('currency', 8)->default('usd');
            $table->string('status', 24)->default('active')->index();
            $table->string('stripe_customer_id', 120)->nullable();
            $table->string('stripe_subscription_id', 120)->nullable();
            $table->string('stripe_session_id', 160)->nullable()->index();
            $table->timestamp('current_period_start')->nullable();
            $table->timestamp('current_period_end')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('billing_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained('subscriptions')->nullOnDelete();
            $table->string('invoice_number', 64)->unique();
            $table->string('stripe_session_id', 160)->nullable()->index();
            $table->string('stripe_payment_intent_id', 120)->nullable();
            $table->string('plan_name', 120);
            $table->string('billing_interval', 16)->default('monthly');
            $table->unsignedInteger('amount_cents')->default(0);
            $table->string('currency', 8)->default('usd');
            $table->string('status', 24)->default('open')->index();
            $table->string('payment_method_brand', 32)->nullable();
            $table->string('payment_method_last4', 8)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_invoices');
        Schema::dropIfExists('subscriptions');
    }
};
