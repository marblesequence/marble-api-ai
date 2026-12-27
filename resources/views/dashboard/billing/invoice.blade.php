@extends('layouts.dashboard')

@section('title', 'Invoice '.$invoice->invoice_number)

@section('content')
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard.billing.index') }}" class="dc-btn-secondary">Back to Billing</a>
        <button type="button" onclick="window.print()" class="dc-btn-primary">Print Receipt</button>
    </div>

    <div class="surface-card p-6 sm:p-10 max-w-3xl mx-auto">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[var(--border-subtle)] pb-6">
            <div>
                <div class="inline-flex items-center rounded-lg bg-[#14201c] px-3 py-1.5 mb-3">
                    <img src="{{ asset('images/brand/logo-full.png') }}" alt="MarbleSequence" class="h-7 w-auto object-contain">
                </div>
                <h1 class="text-2xl font-extrabold text-[var(--text-primary)]">Invoice</h1>
                <p class="mt-1 font-mono text-[0.84rem] text-[var(--text-tertiary)]">{{ $invoice->invoice_number }}</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-[var(--text-primary)]">{{ config('marblesequence.offices.usa.legal_name') }}</p>
                <p class="text-[0.8rem] text-[var(--text-tertiary)]">{{ config('marblesequence.offices.usa.address') }}</p>
                <p class="text-[0.8rem] text-[var(--text-tertiary)]">{{ config('marblesequence.offices.usa.phone') }}</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6 py-6 border-b border-[var(--border-subtle)] text-[0.85rem]">
            <div>
                <p class="text-[0.72rem] uppercase tracking-wider font-semibold text-[var(--text-tertiary)]">Billed To</p>
                <p class="mt-1 font-semibold text-[var(--text-primary)]">{{ $invoice->user?->name }}</p>
                <p class="text-[var(--text-secondary)]">{{ $invoice->user?->email }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-[0.72rem] uppercase tracking-wider font-semibold text-[var(--text-tertiary)]">Status</p>
                <p class="mt-1"><span class="dc-badge {{ $invoice->status === 'paid' ? 'dc-badge-success' : 'dc-badge-warning' }}">{{ strtoupper($invoice->status) }}</span></p>
                <p class="mt-1 text-[0.8rem] text-[var(--text-tertiary)]">Issued: {{ ($invoice->paid_at ?? $invoice->created_at)?->format('F j, Y') }}</p>
            </div>
        </div>

        <table class="dc-table mt-4">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Interval</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="font-semibold text-[var(--text-primary)]">MarbleSequence — {{ $invoice->plan_name }}</td>
                    <td>{{ ucfirst($invoice->billing_interval) }}</td>
                    <td class="text-right font-mono">{{ $invoice->formattedAmount() }}</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-6 pt-4 border-t border-[var(--border-subtle)] flex items-center justify-between">
            <span class="text-[0.82rem] text-[var(--text-tertiary)]">
                @if ($invoice->payment_method_last4)
                    Paid with {{ $invoice->payment_method_brand ?? 'Card' }} ending {{ $invoice->payment_method_last4 }}
                @else
                    Stripe Sandbox Invoice
                @endif
            </span>
            <span class="text-xl font-extrabold text-[var(--text-primary)] tabular-nums">{{ $invoice->formattedAmount() }} {{ strtoupper($invoice->currency) }}</span>
        </div>
    </div>
@endsection
