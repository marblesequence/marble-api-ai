@extends('layouts.landing')

@section('title', 'Secure Checkout | '.$plan['name'].' | MarbleSequence')
@section('description', 'Complete your MarbleSequence subscription securely with Stripe.')

@section('content')
    <section class="relative overflow-hidden border-b border-line pt-14 pb-10 lg:pt-20 lg:pb-12">
        <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>
        <div class="container-oz relative">
            <a href="{{ route('pricing') }}" class="inline-flex items-center gap-1.5 text-[0.84rem] text-muted hover:text-text mb-4">
                Back to pricing plans
            </a>
            <h1 class="h-section text-text">Secure Checkout</h1>
            <p class="lead max-w-2xl">
                Complete your {{ $plan['name'] }} subscription securely with Stripe.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container-oz max-w-5xl">
            @if ($receipt)
                <div class="card card-pad mb-8 border-ok/50 bg-ok/5" role="status">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="badge badge-ok">Payment Confirmed</span>
                            <h2 class="mt-3 text-2xl font-semibold text-text">Thank you, {{ $receipt['customer_name'] }}</h2>
                            <p class="mt-1.5 text-[0.9rem] text-muted">
                                Your subscription for <strong class="text-text">{{ $receipt['plan_name'] }}</strong> ({{ $receipt['interval'] }}) is confirmed.
                            </p>
                        </div>
                        <div class="text-left sm:text-right font-mono text-[0.82rem]">
                            <p class="text-faint">Invoice</p>
                            <p class="text-text font-medium">{{ $receipt['invoice_number'] }}</p>
                            <p class="mt-2 text-faint">Total Paid</p>
                            <p class="text-ok font-semibold">{{ $receipt['amount'] }}</p>
                        </div>
                    </div>
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-4 text-[0.84rem] text-muted">
                        <span>Method: {{ $receipt['card_brand'] }} ending {{ $receipt['card_last4'] }} | Receipt sent to {{ $receipt['customer_email'] }}</span>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('register') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">Create Dashboard Account</a>
                            <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">Return Home</a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card overflow-hidden p-0 grid lg:grid-cols-[0.95fr_1.05fr]">
                <div class="bg-bg-raised border-b lg:border-b-0 lg:border-r border-line p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span class="badge badge-ok">Secured by Stripe</span>
                        <h2 class="mt-4 text-2xl font-semibold text-text">{{ $plan['name'] }}</h2>
                        <p class="mt-2 text-[0.88rem] text-muted">{{ $plan['description'] }}</p>

                        <div class="mt-6 flex gap-2">
                            <a href="{{ route('pricing.checkout', ['plan' => $plan['key'], 'interval' => 'monthly']) }}"
                               class="chip-btn h-8 {{ $interval === 'monthly' ? 'bg-surface-2 text-text border-line-strong' : '' }}"
                               aria-pressed="{{ $interval === 'monthly' ? 'true' : 'false' }}">Monthly</a>
                            <a href="{{ route('pricing.checkout', ['plan' => $plan['key'], 'interval' => 'annual']) }}"
                               class="chip-btn h-8 {{ $interval === 'annual' ? 'bg-surface-2 text-text border-line-strong' : '' }}"
                               aria-pressed="{{ $interval === 'annual' ? 'true' : 'false' }}">Annual (-20%)</a>
                        </div>

                        <div class="mt-6 border-y border-line py-5">
                            <p class="mono-label">Amount due</p>
                            <p class="stat-num mt-2 text-text">{{ $amountFormatted }}</p>
                            <p class="mt-1 font-mono text-[0.76rem] text-faint">Billed {{ $interval }} (USD)</p>
                        </div>

                        <ul class="mt-6 grid gap-2.5 text-[0.86rem] text-muted">
                            @foreach ($plan['features'] as $feature)
                                <li class="flex items-start gap-2.5">
                                    <x-icon name="check" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-8 flex items-center gap-2 border-t border-line pt-4 text-[0.78rem] text-muted">
                        <x-icon name="lock" class="h-4 w-4 flex-none text-accent-ink"/>
                        <span>256-bit TLS encrypted checkout powered by Stripe.</span>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <h2 class="text-xl font-semibold text-text">Billing details</h2>
                    <p class="mt-1 text-[0.85rem] text-muted">Enter your billing and card details to complete checkout.</p>

                    @if ($errors->has('stripe'))
                        <div class="mt-4 rounded-xl border border-err/40 bg-err/10 px-4 py-3 text-[0.85rem] text-err">
                            {{ $errors->first('stripe') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pricing.checkout.process', ['plan' => $plan['key']]) }}" class="mt-6 grid gap-4">
                        @csrf
                        <input type="hidden" name="billing_interval" value="{{ $interval }}">

                        <div>
                            <label for="customer_name" class="label">Full name <span class="text-err">*</span></label>
                            <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" class="input" placeholder="Enter your name" autocomplete="name" required>
                            @error('customer_name')<p class="mt-1 text-[0.78rem] text-err">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="customer_email" class="label">Work email <span class="text-err">*</span></label>
                            <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" class="input" placeholder="Enter your email address" autocomplete="email" required>
                            @error('customer_email')<p class="mt-1 text-[0.78rem] text-err">{{ $message }}</p>@enderror
                        </div>

                        @if (! $hasLiveStripe)
                            <div>
                                <label for="card_number" class="label">Card number <span class="text-err">*</span></label>
                                <input id="card_number" name="card_number" type="text" value="{{ old('card_number') }}" class="input font-mono" placeholder="Enter card number" autocomplete="cc-number" inputmode="numeric" required>
                                @error('card_number')<p class="mt-1 text-[0.78rem] text-err">{{ $message }}</p>@enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="card_expiry" class="label">Expiry (MM/YY) <span class="text-err">*</span></label>
                                    <input id="card_expiry" name="card_expiry" type="text" value="{{ old('card_expiry') }}" class="input font-mono" placeholder="MM/YY" autocomplete="cc-exp" required>
                                    @error('card_expiry')<p class="mt-1 text-[0.78rem] text-err">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="card_cvc" class="label">CVC <span class="text-err">*</span></label>
                                    <input id="card_cvc" name="card_cvc" type="text" value="{{ old('card_cvc') }}" class="input font-mono" placeholder="CVC" autocomplete="cc-csc" inputmode="numeric" required>
                                    @error('card_cvc')<p class="mt-1 text-[0.78rem] text-err">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary btn-lg mt-2 w-full">
                            {{ $hasLiveStripe ? 'Continue to Stripe Checkout' : 'Pay '.$amountFormatted }}
                            <x-icon name="arrow-right" class="icon icon-shift"/>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
