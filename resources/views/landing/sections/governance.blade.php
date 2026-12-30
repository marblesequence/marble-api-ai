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
            <!-- Left: Governance Pillars & Built-in Security -->
            <div class="card card-pad flex flex-col justify-between" data-reveal>
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-lg font-semibold text-text">Service Activity Overview</h3>
                        <span class="badge badge-ok font-mono text-[0.68rem]">Audit-ready</span>
                    </div>
                    <p class="mt-1.5 text-[0.86rem] text-muted">Five built-in governance controls record ownership, configuration changes, and request activity inside a tamper-evident enterprise audit store.</p>

                    <ul class="mt-6 grid gap-3">
                        @foreach ($governancePillars as $pillar)
                            <li class="flex items-start gap-3 rounded-xl border border-line bg-bg-raised px-4 py-3">
                                <x-icon name="shield" class="mt-0.5 h-4 w-4 flex-none text-accent-ink"/>
                                <div>
                                    <p class="text-[0.88rem] font-medium text-text">{{ $pillar['title'] }}</p>
                                    <p class="mt-0.5 text-[0.8rem] text-muted">{{ $pillar['detail'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-6 flex flex-wrap gap-2 border-t border-line pt-5 text-[0.75rem]">
                    <span class="badge">SHA-256 hashed API keys</span>
                    <span class="badge">CSRF &amp; Turnstile protection</span>
                    <span class="badge">Immutable activity log</span>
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
                    Every role also includes scoped access to <strong class="font-medium text-text">Request History and Tracking</strong> and <strong class="font-medium text-text">Usage and Performance Tracking</strong>.
                </div>
            </div>
        </div>
    </div>
</section>
