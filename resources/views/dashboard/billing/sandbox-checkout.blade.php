@extends('layouts.dashboard')

@section('title', 'Stripe Sandbox Checkout')

@section('content')
    <div class="mx-auto max-w-4xl grid lg:grid-cols-[0.95fr_1.05fr] overflow-hidden surface-card">
        <!-- Left Order Summary -->
        <div class="bg-[#14201c] text-white p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="dc-badge bg-amber-400/20 text-amber-300 border border-amber-300/30">Stripe Test Mode</span>
                </div>
                <h1 class="mt-4 text-xl font-bold">{{ $invoice->plan_name }}</h1>
                <p class="mt-1 text-[0.84rem] text-white/65">Invoice {{ $invoice->invoice_number }}</p>

                <div class="mt-6 pt-6 border-t border-white/10">
                    <p class="text-[0.72rem] uppercase tracking-wider text-white/55">Total due</p>
                    <p class="mt-1 text-3xl font-extrabold tabular-nums">{{ $invoice->formattedAmount() }}</p>
                    <p class="mt-1 text-[0.8rem] text-white/65">Billed {{ $invoice->billing_interval }}</p>
                </div>

                <div class="mt-6 rounded-xl border border-white/10 bg-white/5 p-4 space-y-2 text-[0.78rem]">
                    <p class="font-semibold text-white">Official Stripe Test Cards</p>
                    <button type="button" onclick="document.getElementById('card_number').value='4242 4242 4242 4242'" class="w-full text-left flex items-center justify-between rounded-lg bg-white/5 hover:bg-white/10 px-3 py-2">
                        <span class="font-mono text-primary-300">4242 4242 4242 4242</span>
                        <span class="text-white/60">Approve</span>
                    </button>
                    <button type="button" onclick="document.getElementById('card_number').value='4000 0000 0000 0002'" class="w-full text-left flex items-center justify-between rounded-lg bg-white/5 hover:bg-white/10 px-3 py-2">
                        <span class="font-mono text-amber-300">4000 0000 0000 0002</span>
                        <span class="text-white/60">Decline</span>
                    </button>
                </div>
            </div>

            <p class="mt-8 text-[0.74rem] text-white/50">No real payment is charged in sandbox mode.</p>
        </div>

        <!-- Right Card Form -->
        <div class="p-6 sm:p-8">
            <h2 class="text-lg font-bold text-[var(--text-primary)]">Card details</h2>
            <p class="mt-1 text-[0.82rem] text-[var(--text-tertiary)]">Complete checkout using a Stripe test card.</p>

            <form method="POST" action="{{ route('dashboard.billing.sandbox.complete', $invoice) }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="cardholder_name" class="dc-label">Cardholder name</label>
                    <input id="cardholder_name" name="cardholder_name" type="text" value="{{ old('cardholder_name', auth()->user()->name) }}" class="dc-input" required>
                </div>
                <div>
                    <label for="card_number" class="dc-label">Card number</label>
                    <input id="card_number" name="card_number" type="text" value="{{ old('card_number', '4242 4242 4242 4242') }}" class="dc-input font-mono" required>
                    @error('card_number')
                        <p class="mt-1 text-[0.78rem] text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="card_expiry" class="dc-label">Expiry (MM/YY)</label>
                        <input id="card_expiry" name="card_expiry" type="text" value="{{ old('card_expiry', '12/29') }}" class="dc-input font-mono" required>
                    </div>
                    <div>
                        <label for="card_cvc" class="dc-label">CVC</label>
                        <input id="card_cvc" name="card_cvc" type="text" value="{{ old('card_cvc', '424') }}" class="dc-input font-mono" required>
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
