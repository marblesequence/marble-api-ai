@extends('layouts.dashboard')

@section('title', 'Secure Checkout')

@section('content')
    <div class="mx-auto max-w-4xl grid lg:grid-cols-[0.95fr_1.05fr] overflow-hidden surface-card">
        <!-- Left Order Summary -->
        <div class="bg-[#14201c] text-white p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="dc-badge bg-primary-500/20 text-primary-200 border border-primary-400/30">Secured by Stripe</span>
                </div>
                <h1 class="mt-4 text-xl font-bold">{{ $invoice->plan_name }}</h1>
                <p class="mt-1 text-[0.84rem] text-white/65">Invoice {{ $invoice->invoice_number }}</p>

                <div class="mt-6 pt-6 border-t border-white/10">
                    <p class="text-[0.72rem] uppercase tracking-wider text-white/55">Total due</p>
                    <p class="mt-1 text-3xl font-extrabold tabular-nums">{{ $invoice->formattedAmount() }}</p>
                    <p class="mt-1 text-[0.8rem] text-white/65">Billed {{ $invoice->billing_interval }}</p>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-2 border-t border-white/10 pt-4 text-[0.74rem] text-white/60">
                <x-icon name="lock" class="size-4 text-primary-300 shrink-0"/>
                <span>256-bit TLS encrypted payment processing powered by Stripe.</span>
            </div>
        </div>

        <!-- Right Card Form -->
        <div class="p-6 sm:p-8">
            <h2 class="text-lg font-bold text-[var(--text-primary)]">Card details</h2>
            <p class="mt-1 text-[0.82rem] text-[var(--text-tertiary)]">Complete checkout using your payment card.</p>

            <form method="POST" action="{{ route('dashboard.billing.sandbox.complete', $invoice) }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="cardholder_name" class="dc-label">Cardholder name</label>
                    <input id="cardholder_name" name="cardholder_name" type="text" value="{{ old('cardholder_name', auth()->user()->name) }}" class="dc-input" placeholder="Enter cardholder name" autocomplete="cc-name" required>
                </div>
                <div>
                    <label for="card_number" class="dc-label">Card number</label>
                    <input id="card_number" name="card_number" type="text" value="{{ old('card_number') }}" class="dc-input font-mono" placeholder="Enter card number" autocomplete="cc-number" inputmode="numeric" required>
                    @error('card_number')
                        <p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="card_expiry" class="dc-label">Expiry (MM/YY)</label>
                        <input id="card_expiry" name="card_expiry" type="text" value="{{ old('card_expiry') }}" class="dc-input font-mono" placeholder="MM/YY" autocomplete="cc-exp" required>
                    </div>
                    <div>
                        <label for="card_cvc" class="dc-label">CVC</label>
                        <input id="card_cvc" name="card_cvc" type="text" value="{{ old('card_cvc') }}" class="dc-input font-mono" placeholder="CVC" autocomplete="cc-csc" inputmode="numeric" required>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap gap-2">
                    <button type="submit" class="dc-btn-primary flex-1 !py-2.5">
                        Pay {{ $invoice->formattedAmount() }}
                    </button>
                    <a href="{{ route('dashboard.billing.index') }}" class="dc-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
