<section id="governance" class="section divider-x bg-bg-raised" aria-labelledby="governance-title">
    <div class="container-oz">
        <div class="section-head" data-reveal>
            <h2 id="governance-title" class="h-section text-text">
                Keep Your AI Services Organised and Secure
            </h2>
            <p class="lead">
                Manage access, review service activity, and keep important changes organised. MarbleSequence helps teams maintain clear records of their AI models, API connections, and platform usage.
            </p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            <!-- Left: Ozmio-style 90-day uptime telemetry bars -->
            <div class="card card-pad flex flex-col justify-between" data-reveal>
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-lg font-semibold text-text">Service Activity Overview</h3>
                        <span class="badge badge-ok font-mono text-[0.68rem]">90-day view</span>
                    </div>
                    <p class="mt-1.5 text-[0.86rem] text-muted">Review service availability and monitor the activity of your connected API services over time.</p>

                    <ul class="mt-7 grid gap-6">
                        @foreach ([
                            ['name' => 'Model Registry API', 'pct' => '99.99%', 'warns' => [74], 'downs' => []],
                            ['name' => 'Endpoint Config Store', 'pct' => '99.98%', 'warns' => [42, 68], 'downs' => []],
                            ['name' => 'Request Audit Ledger', 'pct' => '99.95%', 'warns' => [51], 'downs' => [28]],
                        ] as $svc)
                            <li>
                                <div class="flex items-center justify-between text-[0.88rem]">
                                    <span class="font-medium text-text">{{ $svc['name'] }}</span>
                                    <span class="font-mono text-[0.78rem] text-muted">{{ $svc['pct'] }}</span>
                                </div>
                                <div class="uptime mt-2.5" aria-hidden="true">
                                    @for ($d = 1; $d <= 90; $d++)
                                        @php
                                            $cls = in_array($d, $svc['downs']) ? 'down' : (in_array($d, $svc['warns']) ? 'warn' : 'up');
                                        @endphp
                                        <span class="{{ $cls }}"></span>
                                    @endfor
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-4 flex justify-between font-mono text-[0.7rem] text-faint" aria-hidden="true">
                        <span>90 days ago</span>
                        <span>today</span>
                    </div>
                </div>

                <div class="mt-8 border-t border-line pt-6">
                    <p class="mono-label mb-3">5 Governance Pillars</p>
                    <ul class="grid gap-2 sm:grid-cols-2">
                        @foreach ($governancePillars as $pillar)
                            <li class="flex items-start gap-2 text-[0.83rem] text-muted">
                                <x-icon name="shield" class="mt-0.5 h-3.5 w-3.5 flex-none text-accent-ink"/>
                                <span>{{ $pillar['title'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Right: 4-Role RBAC Matrix -->
            <div class="card overflow-hidden p-0 flex flex-col" data-reveal>
                <div class="p-6 pb-4">
                    <h3 class="text-lg font-semibold text-text">Access Management</h3>
                    <p class="mt-1.5 text-[0.86rem] text-muted">Give team members access based on their responsibilities. Manage platform settings, AI models, API connections, and reports through four different access roles.</p>
                </div>
                <div class="overflow-x-auto border-t border-line flex-1">
                    <table class="data-table w-full min-w-[34rem]">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Registry</th>
                                <th>Endpoints</th>
                                <th>API Keys</th>
                                <th>Configs</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rbacRoles as $role)
                                <tr>
                                    <th scope="row" class="text-text font-medium">
                                        {{ $role['role'] }}
                                    </th>
                                    <td>{{ $role['permissions']['registry'] }}</td>
                                    <td>{{ $role['permissions']['endpoints'] }}</td>
                                    <td>{{ $role['permissions']['keys'] }}</td>
                                    <td>{{ $role['permissions']['configs'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-line bg-surface-2 px-6 py-4 text-[0.82rem] text-muted">
                    Every role also includes scoped access to <strong class="font-medium text-text">Inference Request History</strong> and <strong class="font-medium text-text">Usage &amp; Performance Analytics</strong>.
                </div>
            </div>
        </div>
    </div>
</section>
