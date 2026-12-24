@extends('layouts.dashboard')

@section('title', 'Billing & Plans')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Billing &amp; Subscriptions</h1>
            <p class="text-[0.84rem] text-[var(--text-tertiary)]">Manage your MarbleSequence workspace plan, Stripe Sandbox checkout, and invoice history.</p>
        </div>
        <span class="dc-badge {{ $isLiveSandbox ? 'dc-badge-success' : 'dc-badge-warning' }}">
            {{ $isLiveSandbox ? 'Connected to Stripe Test API' : 'Stripe Interactive Sandbox Mode' }}
        </span>
    </div>

    <!-- Active Subscription Banner -->
    <section class="hero-banner p-5 lg:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[0.7rem] uppercase tracking-wider font-semibold text-white/65">Current Subscription</p>
                @if ($activeSubscription)
                    <h2 class="mt-1 text-2xl font-extrabold text-white">{{ $activeSubscription->plan_name }}</h2>
                    <p class="mt-1 text-[0.86rem] text-white/75">
                        {{ $activeSubscription->formattedAmount() }} / {{ $activeSubscription->billing_interval === 'annual' ? 'year' : 'month' }}
                        @if ($activeSubscription->current_period_end)
                            — Renews {{ $activeSubscription->current_period_end->format('M j, Y') }}
                        @endif
                    </p>
                @else
                    <h2 class="mt-1 text-2xl font-extrabold text-white">No active paid plan</h2>
                    <p class="mt-1 text-[0.86rem] text-white/75">Select a plan below to activate via Stripe Sandbox checkout.</p>
                @endif
            </div>

            @if ($activeSubscription && auth()->user()->isAdmin() && $activeSubscription->plan_key !== 'developer')
                <form method="POST" action="{{ route('dashboard.billing.subscription.cancel') }}" onsubmit="return confirm('Cancel current subscription?');">
                    @csrf
                    <button type="submit" class="rounded-lg border border-white/25 bg-white/10 px-4 py-2 text-[0.82rem] font-semibold text-white hover:bg-white/20 transition-colors">
                        Cancel Subscription
                    </button>
                </form>
            @endif
        </div>
    </section>

    @if (! $isLiveSandbox)
        <div class="surface-card p-4 border-amber-300/70 dark:border-amber-700/60 bg-amber-50/70 dark:bg-amber-950/25 text-[0.83rem] text-[var(--text-secondary)]">
            <strong class="text-[var(--text-primary)]">Stripe Sandbox Ready:</strong>
            Currently running with the built-in interactive Stripe test-card checkout (`4242 4242 4242 4242`). Paste your <code class="font-mono text-[0.78rem]">STRIPE_KEY</code> and <code class="font-mono text-[0.78rem]">STRIPE_SECRET</code> (`sk_test_...`) in <code class="font-mono text-[0.78rem]">.env</code> to redirect directly to Stripe's hosted Checkout page.
        </div>
    @endif

    <!-- Plan Selection Cards -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        @foreach ($plans as $plan)
            @php
                $isCurrent = $activeSubscription && $activeSubscription->plan_key === $plan['key'];
                $monthlyDisplay = '$'.number_format($plan['monthly_cents'] / 100, 0);
                $annualDisplay = '$'.number_format($plan['annual_cents'] / 100, 0);
            @endphp
            <article class="surface-card p-5 flex flex-col justify-between {{ ! empty($plan['featured']) ? 'border-primary-500/60' : '' }}">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-[1.05rem] font-bold text-[var(--text-primary)]">{{ $plan['name'] }}</h3>
                        @if ($isCurrent)
                            <span class="dc-badge dc-badge-success">Current</span>
                        @elseif (! empty($plan['featured']))
                            <span class="dc-badge dc-badge-info">Popular</span>
                        @endif
                    </div>
                    <p class="mt-1.5 text-[0.82rem] text-[var(--text-tertiary)]">{{ $plan['description'] }}</p>

                    <div class="mt-4 pt-4 border-t border-[var(--border-subtle)] flex items-baseline gap-2">
                        <span class="text-2xl font-extrabold text-[var(--text-primary)]">{{ $monthlyDisplay }}</span>
                        <span class="text-[0.78rem] text-[var(--text-tertiary)]">/ month</span>
                        @if ($plan['annual_cents'] > 0)
                            <span class="ml-auto font-mono text-[0.72rem] text-primary-600 dark:text-primary-400">{{ $annualDisplay }}/yr</span>
                        @endif
                    </div>

                    <ul class="mt-4 space-y-2 text-[0.82rem] text-[var(--text-secondary)]">
                        @foreach ($plan['features'] as $feat)
                            <li class="flex items-start gap-2">
                                <x-icon name="check" class="size-4 text-primary-600 dark:text-primary-400 shrink-0 mt-0.5"/>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if (auth()->user()->isAdmin() || auth()->user()->canManageKeys())
                    <form method="POST" action="{{ route('dashboard.billing.checkout') }}" class="mt-5 pt-4 border-t border-[var(--border-subtle)] space-y-2.5">
                        @csrf
                        <input type="hidden" name="plan_key" value="{{ $plan['key'] }}">
                        @if ($plan['monthly_cents'] > 0)
                            <select name="billing_interval" class="dc-select !py-1.5 !text-xs">
                                <option value="monthly">Monthly ({{ $monthlyDisplay }}/mo)</option>
                                <option value="annual">Annual ({{ $annualDisplay }}/yr — Save 20%)</option>
                            </select>
                        @else
                            <input type="hidden" name="billing_interval" value="monthly">
                        @endif
                        <button type="submit" class="{{ ! empty($plan['featured']) ? 'dc-btn-primary' : 'dc-btn-secondary' }} w-full">
                            @if ($plan['monthly_cents'] === 0)
                                Switch to Developer
                            @else
                                Checkout with Stripe Sandbox
                            @endif
                        </button>
                    </form>
                @endif
            </article>
        @endforeach
    </section>

    <!-- Invoices Table -->
    <section class="surface-card overflow-hidden">
        <div class="px-5 py-4 border-b border-[var(--border-subtle)] flex items-center justify-between">
            <h2 class="text-[1rem] font-bold text-[var(--text-primary)]">Invoice History</h2>
            <span class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ $invoices->total() }} records</span>
        </div>
        <div class="overflow-x-auto">
            <table class="dc-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Plan</th>
                        <th>Interval</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-right">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $inv)
                        <tr>
                            <td class="font-mono text-[0.78rem] font-medium text-[var(--text-primary)]">{{ $inv->invoice_number }}</td>
                            <td>{{ $inv->plan_name }}</td>
                            <td>{{ ucfirst($inv->billing_interval) }}</td>
                            <td class="font-mono tabular-nums">{{ $inv->formattedAmount() }}</td>
                            <td class="text-[var(--text-secondary)]">
                                @if ($inv->payment_method_last4)
                                    {{ $inv->payment_method_brand ?? 'Card' }} ending {{ $inv->payment_method_last4 }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($inv->status === 'paid')
                                    <span class="dc-badge dc-badge-success">Paid</span>
                                @elseif ($inv->status === 'failed')
                                    <span class="dc-badge dc-badge-danger">Failed</span>
                                @else
                                    <span class="dc-badge dc-badge-warning">{{ ucfirst($inv->status) }}</span>
                                @endif
                            </td>
                            <td class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ ($inv->paid_at ?? $inv->created_at)?->format('Y-m-d') }}</td>
                            <td class="text-right">
                                <a href="{{ route('dashboard.billing.invoice', $inv) }}" class="dc-btn-secondary !py-1 !px-2.5 !text-xs">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-8 text-[var(--text-tertiary)]">No invoices yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($invoices->hasPages())
            <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $invoices->links() }}</div>
        @endif
    </section>
@endsection
