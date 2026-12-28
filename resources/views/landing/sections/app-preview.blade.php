<section id="preview" class="section divider-x bg-bg-raised" aria-labelledby="preview-title">
    <div class="container-oz">
        <div class="section-head" data-reveal>
            <h2 id="preview-title" class="h-section text-text">
                Everything You Need to Manage AI Services
            </h2>
            <p class="lead">
                Explore six useful tools designed to help you manage AI models, API connections, access details, settings, and usage activity. Keep important information organised and manage your services from one central dashboard.
            </p>
        </div>

        <div class="mt-10" data-tabs data-reveal>
            <div class="no-scrollbar -mx-5 flex gap-2 overflow-x-auto px-5 pb-4 lg:mx-0 lg:px-0" role="tablist" aria-label="Dashboard module previews">
                @foreach ($modules as $idx => $mod)
                    <button type="button"
                            role="tab"
                            id="pt-{{ $mod['key'] }}"
                            aria-controls="pp-{{ $mod['key'] }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            tabindex="{{ $idx === 0 ? '0' : '-1' }}"
                            class="chip-btn flex-none">
                        <x-icon :name="$mod['icon']" class="h-3.5 w-3.5"/>
                        {{ $mod['name'] }}
                    </button>
                @endforeach
            </div>

            <div class="card overflow-hidden p-0">
                <div class="flex flex-wrap items-center gap-3 border-b border-line bg-surface-2 px-4 py-3">
                    <p class="font-mono text-[0.74rem] text-muted">console.marblesequence.com / <span class="text-text">dashboard</span></p>
                </div>

                <!-- 01 Registry Panel -->
                <div id="pp-registry" role="tabpanel" aria-labelledby="pt-registry" class="p-6 lg:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/model-registry.png') }}" alt="Model Registry" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">AI Model Management</h3>
                                <p class="text-[0.86rem] text-muted">Keep your AI models organised with their versions, descriptions, assigned owners, and current status.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">8 models (6 active)</span>
                    </div>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach (array_slice($modelsCatalog, 0, 3) as $m)
                            <div class="rounded-xl border border-line bg-bg-raised p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-mono text-[0.75rem] text-accent-ink">{{ $m['version'] }}</span>
                                    <span class="badge badge-ok text-[0.65rem]">{{ $m['status'] }}</span>
                                </div>
                                <p class="mt-2 font-medium text-text">{{ $m['display'] }}</p>
                                <p class="mt-1 font-mono text-[0.73rem] text-faint">{{ $m['slug'] }}</p>
                                <div class="mt-3 flex items-center justify-between border-t border-line pt-3 text-[0.75rem] text-muted">
                                    <span>{{ $m['owner'] }}</span>
                                    <span class="font-mono">{{ $m['context'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 02 Endpoints Panel -->
                <div id="pp-endpoints" role="tabpanel" aria-labelledby="pt-endpoints" class="p-6 lg:p-8" hidden>
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/api-endpoint-management.png') }}" alt="API Endpoint Management" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">API Connection Management</h3>
                                <p class="text-[0.86rem] text-muted">Organise your API connections, link them to the right AI models, and check their current availability.</p>
                            </div>
                        </div>
                        <span class="badge badge-ok font-mono">4 routes healthy</span>
                    </div>
                    <div class="mt-6 grid gap-3">
                        @foreach ([
                            ['url' => 'https://api.marblesequence.com/v1/chat/completions', 'model' => 'ms-llama-3.3-70b-v2', 'latency' => '138 ms', 'status' => 'Active'],
                            ['url' => 'https://api.marblesequence.com/v1/reasoning/completions', 'model' => 'ms-nemotron-49b-v1', 'latency' => '154 ms', 'status' => 'Active'],
                            ['url' => 'https://api.marblesequence.com/v1/code/completions', 'model' => 'ms-mistral-codestral-22b', 'latency' => '96 ms', 'status' => 'Active'],
                            ['url' => 'https://api.marblesequence.com/v1/embeddings', 'model' => 'ms-bge-m3-embed', 'latency' => '29 ms', 'status' => 'Active'],
                        ] as $ep)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-bg-raised px-4 py-3.5">
                                <div class="min-w-0">
                                    <p class="truncate font-mono text-[0.82rem] text-text">{{ $ep['url'] }}</p>
                                    <p class="mt-0.5 text-[0.76rem] text-muted">Bound to <span class="font-mono text-accent-ink">{{ $ep['model'] }}</span></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-[0.78rem] text-muted">{{ $ep['latency'] }}</span>
                                    <span class="badge badge-ok text-[0.66rem]">{{ $ep['status'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 03 API Keys Panel -->
                <div id="pp-keys" role="tabpanel" aria-labelledby="pt-keys" class="p-6 lg:p-8" hidden>
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/api-key-management.png') }}" alt="API Key Management" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">API Access Management</h3>
                                <p class="text-[0.86rem] text-muted">Keep API access details organised by recording assigned owners, usage information, and access status.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">Masked storage</span>
                    </div>
                    <div class="mt-6 overflow-x-auto rounded-xl border border-line">
                        <table class="data-table w-full min-w-[40rem]">
                            <thead>
                                <tr>
                                    <th>Key Prefix</th>
                                    <th>Owner</th>
                                    <th>Description</th>
                                    <th>Env</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-text">ms_live_••••9a42</td>
                                    <td class="font-sans">billing-svc@acme.io</td>
                                    <td class="font-sans">Checkout invoice summarization</td>
                                    <td>prod</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">Active</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">ms_live_••••3f18</td>
                                    <td class="font-sans">ml-ops@marblesequence.com</td>
                                    <td class="font-sans">Reasoning eval pipeline</td>
                                    <td>prod</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">Active</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">ms_stg_••••7c09</td>
                                    <td class="font-sans">dev-platform@acme.io</td>
                                    <td class="font-sans">Codestral IDE staging key</td>
                                    <td>staging</td>
                                    <td><span class="badge badge-warn text-[0.65rem]">Revoked</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 04 Requests Panel -->
                <div id="pp-requests" role="tabpanel" aria-labelledby="pt-requests" class="p-6 lg:p-8" hidden>
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/inference-request-history.png') }}" alt="Inference Request History" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">Request History and Tracking</h3>
                                <p class="text-[0.86rem] text-muted">Keep a record of API requests, including their associated models, dates, response status, and processing times.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">1.4M logged requests</span>
                    </div>
                    <div class="mt-6 overflow-x-auto rounded-xl border border-line">
                        <table class="data-table w-full min-w-[42rem]">
                            <thead>
                                <tr>
                                    <th>Request ID</th>
                                    <th>Model</th>
                                    <th>Timestamp (UTC)</th>
                                    <th>Latency</th>
                                    <th>HTTP Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-text">req_ms_01JFQ8K9V2</td>
                                    <td class="text-accent-ink">ms-llama-3.3-70b-v2</td>
                                    <td>2026-12-22 11:24:08</td>
                                    <td>138 ms</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">200 OK</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">req_ms_01JFQ8M4P8</td>
                                    <td class="text-accent-ink">ms-nemotron-49b-v1</td>
                                    <td>2026-12-22 11:24:01</td>
                                    <td>154 ms</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">200 OK</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">req_ms_01JFQ8N2R5</td>
                                    <td class="text-accent-ink">ms-qwen-vl-72b</td>
                                    <td>2026-12-22 11:23:54</td>
                                    <td>412 ms</td>
                                    <td><span class="badge badge-warn text-[0.65rem]">429 Limit</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 05 Configs Panel -->
                <div id="pp-configs" role="tabpanel" aria-labelledby="pt-configs" class="p-6 lg:p-8" hidden>
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div>
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/configuration-management.png') }}" alt="Configuration Management" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">Configuration Management</h3>
                                <p class="mt-0.5 text-[0.86rem] text-muted">Keep your model and API settings organised, review details, and track changes consistently.</p>
                            </div>
                        </div>
                            <ul class="mt-5 grid gap-2.5 text-[0.86rem] text-muted">
                                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-accent-ink"/> Schema validation before SQL commit</li>
                                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-accent-ink"/> Explicit timeout, retry, and rate-limit fields</li>
                                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-accent-ink"/> Immutable revision log for rollbacks</li>
                            </ul>
                        </div>
                        <pre class="code rounded-xl border border-line bg-bg-raised p-4"><code>{
  <span class="tok-f">"endpoint"</span>: <span class="tok-s">"chat-completions-prod"</span>,
  <span class="tok-f">"revision"</span>: <span class="tok-n">14</span>,
  <span class="tok-f">"temperature"</span>: <span class="tok-n">0.2</span>,
  <span class="tok-f">"top_p"</span>: <span class="tok-n">0.9</span>,
  <span class="tok-f">"max_tokens"</span>: <span class="tok-n">2048</span>,
  <span class="tok-f">"timeout_ms"</span>: <span class="tok-n">15000</span>,
  <span class="tok-f">"retry_attempts"</span>: <span class="tok-n">2</span>,
  <span class="tok-f">"validated_by"</span>: <span class="tok-s">"ml-engineer"</span>
}</code></pre>
                    </div>
                </div>

                <!-- 06 Analytics Panel -->
                <div id="pp-analytics" role="tabpanel" aria-labelledby="pt-analytics" class="p-6 lg:p-8" hidden>
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/usage-performance-dashboard.png') }}" alt="Usage and Performance Dashboard" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">Usage and Performance Tracking</h3>
                                <p class="text-[0.86rem] text-muted">Monitor API requests, model activity, and service performance through one dashboard.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">Last 14 days</span>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-xl border border-line bg-bg-raised p-4">
                            <p class="mono-label">Total Logged Requests</p>
                            <p class="mt-2 text-2xl font-semibold text-text tabular-nums">2,126,700</p>
                            <p class="mt-1 text-[0.78rem] text-ok">+18.4% vs prior period</p>
                        </div>
                        <div class="rounded-xl border border-line bg-bg-raised p-4">
                            <p class="mono-label">Success Rate</p>
                            <p class="mt-2 text-2xl font-semibold text-text tabular-nums">99.64%</p>
                            <p class="mt-1 text-[0.78rem] text-muted">200 OK responses</p>
                        </div>
                        <div class="rounded-xl border border-line bg-bg-raised p-4">
                            <p class="mono-label">Median Latency</p>
                            <p class="mt-2 text-2xl font-semibold text-text tabular-nums">124 ms</p>
                            <p class="mt-1 text-[0.78rem] text-muted">Across active routes</p>
                        </div>
                    </div>
                    <div class="mt-5 rounded-xl border border-line bg-bg-raised p-4" aria-label="14-day request volume and latency chart">
                        <div class="mb-2 flex items-center justify-between text-[0.72rem] text-faint font-mono">
                            <span>Request volume (bars) &amp; latency trend (line)</span>
                            <span>ms / req</span>
                        </div>
                        <svg viewBox="0 0 700 165" class="h-40 w-full" role="img" aria-label="14-day request volume bars with latency overlay">
                            <!-- Gridlines & Y-axis labels -->
                            <line x1="42" y1="18" x2="690" y2="18" stroke="var(--line)" stroke-width="1"/>
                            <line x1="42" y1="62" x2="690" y2="62" stroke="var(--line)" stroke-width="1"/>
                            <line x1="42" y1="106" x2="690" y2="106" stroke="var(--line)" stroke-width="1"/>
                            <line x1="42" y1="142" x2="690" y2="142" stroke="var(--line-strong)" stroke-width="1"/>
                            <text x="34" y="22" text-anchor="end" font-family="var(--font-mono)" font-size="9" fill="var(--faint)">200K</text>
                            <text x="34" y="66" text-anchor="end" font-family="var(--font-mono)" font-size="9" fill="var(--faint)">100K</text>
                            <text x="34" y="110" text-anchor="end" font-family="var(--font-mono)" font-size="9" fill="var(--faint)">50K</text>
                            <text x="34" y="145" text-anchor="end" font-family="var(--font-mono)" font-size="9" fill="var(--faint)">0</text>
                            @php
                                $bars = [46, 54, 49, 68, 72, 61, 80, 88, 76, 94, 102, 92, 110, 118];
                                $latPoints = [];
                                foreach ($bars as $i => $h) {
                                    $cx = 64 + $i * 45 + 14;
                                    $cy = 128 - (int) round(($i % 3) * 14 + $h * 0.48);
                                    $latPoints[] = $cx.','.$cy;
                                }
                            @endphp
                            @foreach ($bars as $i => $h)
                                <rect x="{{ 64 + $i * 45 }}" y="{{ 142 - $h }}" width="28" height="{{ $h }}" rx="4"
                                      class="{{ $i >= 12 ? 'fill-accent' : 'fill-surface-3' }}"/>
                                @if ($i % 2 === 0)
                                    <text x="{{ 64 + $i * 45 + 14 }}" y="157" text-anchor="middle" font-family="var(--font-mono)" font-size="9" fill="var(--faint)">D-{{ 14 - $i }}</text>
                                @endif
                            @endforeach
                            <polyline points="{{ implode(' ', $latPoints) }}" fill="none" stroke="var(--ok)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            @foreach ($bars as $i => $h)
                                @php
                                    $cx = 64 + $i * 45 + 14;
                                    $cy = 128 - (int) round(($i % 3) * 14 + $h * 0.48);
                                @endphp
                                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3" fill="var(--bg-raised)" stroke="var(--ok)" stroke-width="1.8"/>
                            @endforeach
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
