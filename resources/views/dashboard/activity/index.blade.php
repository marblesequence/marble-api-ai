@extends('layouts.dashboard')

@section('title', 'Activity & Audit')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Activity History &amp; Audit</h1>
            <p class="text-[0.84rem] text-[var(--text-tertiary)]">Chronological log of control-plane operations and landing page submissions.</p>
        </div>
    </div>

    <div class="flex flex-wrap gap-2 border-b border-[var(--border-subtle)] pb-3">
        <a href="{{ route('dashboard.activity.index', ['tab' => 'activity']) }}" class="{{ $tab === 'activity' ? 'dc-btn-primary' : 'dc-btn-secondary' }} !py-1.5 !text-xs">Audit Log</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('dashboard.activity.index', ['tab' => 'inquiries']) }}" class="{{ $tab === 'inquiries' ? 'dc-btn-primary' : 'dc-btn-secondary' }} !py-1.5 !text-xs">Contact Inquiries</a>
            <a href="{{ route('dashboard.activity.index', ['tab' => 'subscribers']) }}" class="{{ $tab === 'subscribers' ? 'dc-btn-primary' : 'dc-btn-secondary' }} !py-1.5 !text-xs">Newsletter Subscribers</a>
        @endif
    </div>

    @if ($tab === 'inquiries' && auth()->user()->isAdmin())
        <div class="surface-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="dc-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Plan</th>
                            <th>Office</th>
                            <th>Message</th>
                            <th>Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inquiries as $inq)
                            <tr>
                                <th scope="row" class="text-left">
                                    <p class="font-semibold text-[var(--text-primary)]">{{ $inq->name }}</p>
                                    <p class="text-[0.74rem] font-normal text-[var(--text-tertiary)]">{{ $inq->email }}</p>
                                </th>
                                <td>{{ $inq->company ?: '—' }}</td>
                                <td><span class="dc-badge dc-badge-info">{{ ucfirst($inq->plan_interest ?: 'general') }}</span></td>
                                <td>{{ $inq->office === 'sri_lanka' ? 'Kandy, SL' : 'San Francisco, USA' }}</td>
                                <td class="max-w-sm text-[0.79rem] text-[var(--text-secondary)]">{{ $inq->message }}</td>
                                <td class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ $inq->created_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-10 text-[var(--text-tertiary)]">No contact inquiries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($inquiries->hasPages())
                <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $inquiries->links() }}</div>
            @endif
        </div>
    @elseif ($tab === 'subscribers' && auth()->user()->isAdmin())
        <div class="surface-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="dc-table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Subscribed At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subscribers as $sub)
                            <tr>
                                <td class="font-mono text-[0.82rem] text-[var(--text-primary)]">{{ $sub->email }}</td>
                                <td class="font-mono text-[0.76rem] text-[var(--text-tertiary)]">{{ $sub->subscribed_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center py-10 text-[var(--text-tertiary)]">No newsletter subscribers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($subscribers->hasPages())
                <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $subscribers->links() }}</div>
            @endif
        </div>
    @else
        <form method="GET" action="{{ route('dashboard.activity.index') }}" class="surface-card p-4 flex flex-wrap gap-3">
            <select name="subject" class="dc-select max-w-xs">
                <option value="">All resource types</option>
                @foreach (['ai_model' => 'Models', 'api_endpoint' => 'Endpoints', 'api_key' => 'API Keys', 'model_configuration' => 'Configurations', 'inference_request' => 'Requests', 'auth' => 'Authentication'] as $k => $lbl)
                    <option value="{{ $k }}" @selected($subject === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="dc-btn-secondary">Filter</button>
        </form>

        <div class="surface-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="dc-table">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Resource</th>
                            <th>Subject</th>
                            <th>Details</th>
                            <th>Actor</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td><span class="dc-badge dc-badge-neutral">{{ $log->action }}</span></td>
                                <td class="font-mono text-[0.75rem] text-[var(--text-tertiary)]">{{ $log->subject_type }}</td>
                                <td class="font-mono text-[0.78rem] font-medium text-[var(--text-primary)]">{{ $log->subject_label }}</td>
                                <td class="text-[0.8rem] text-[var(--text-secondary)] max-w-md">{{ $log->description }}</td>
                                <td>{{ $log->user?->name ?? 'System' }}</td>
                                <td class="font-mono text-[0.74rem] text-[var(--text-tertiary)]">{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-10 text-[var(--text-tertiary)]">No activity records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($logs->hasPages())
                <div class="px-5 py-3 border-t border-[var(--border-subtle)]">{{ $logs->links() }}</div>
            @endif
        </div>
    @endif
@endsection
