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
                    <p class="font-mono text-[0.74rem] text-muted">marblesequence.com / <span class="text-text">dashboard</span></p>
                    <span class="ml-auto font-mono text-[0.68rem] text-faint">Illustrative UI preview</span>
                </div>

                <!-- 01 Registry Panel -->
                <div id="pp-registry" role="tabpanel" aria-labelledby="pt-registry" class="p-6 lg:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/model-registry.png') }}" alt="AI Model Management" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">AI Model Management</h3>
                                <p class="text-[0.86rem] text-muted">Keep your AI models organised with their versions, descriptions, assigned owners, and current status.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">{{ count($modelsCatalog) }} compatible models</span>
                    </div>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach (array_slice($modelsCatalog, 0, 3) as $m)
                            <div class="rounded-xl border border-line bg-bg-raised p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-mono text-[0.75rem] text-accent-ink">{{ $m['version'] }}</span>
                                    <span class="badge badge-ok text-[0.65rem]">{{ $m['status'] }}</span>
                                </div>
                                <p class="mt-2 font-medium text-text">{{ $m['display'] }}</p>
                                <p class="mt-1 font-mono text-[0.72rem] text-faint truncate">{{ $m['slug'] }}</p>
                                <div class="mt-3 flex items-center justify-between border-t border-line pt-3 text-[0.75rem] text-muted">
                                    <span>{{ $m['provider'] }}</span>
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
                                <img src="{{ asset('images/modules/api-endpoint-management.png') }}" alt="API Connection Management" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">API Connection Management</h3>
                                <p class="text-[0.86rem] text-muted">Organise your API connections, link them to the right AI models, and check their current availability.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">External endpoints</span>
                    </div>
                    <div class="mt-6 grid gap-3">
                        @foreach ([
                            ['url' => 'https://your-endpoint.example.com/v1/chat/completions', 'model' => 'meta-llama/llama-3.3-70b-instruct', 'type' => 'REST / JSON'],
                            ['url' => 'https://your-endpoint.example.com/v1/code/completions', 'model' => 'mistralai/codestral-22b', 'type' => 'REST / JSON'],
                            ['url' => 'https://your-endpoint.example.com/v1/code/fim', 'model' => 'deepseek-ai/deepseek-coder-33b', 'type' => 'REST / JSON'],
                            ['url' => 'https://your-endpoint.example.com/v1/embeddings', 'model' => 'baai/bge-m3', 'type' => 'REST / JSON'],
                        ] as $ep)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-bg-raised px-4 py-3.5">
                                <div class="min-w-0">
                                    <p class="truncate font-mono text-[0.82rem] text-text">{{ $ep['url'] }}</p>
                                    <p class="mt-0.5 text-[0.76rem] text-muted">Bound to <span class="font-mono text-accent-ink">{{ $ep['model'] }}</span></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-[0.74rem] text-muted">{{ $ep['type'] }}</span>
                                    <span class="badge badge-ok text-[0.66rem]">External Endpoint</span>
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
                                <img src="{{ asset('images/modules/api-key-management.png') }}" alt="API Access Management" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">API Access Management</h3>
                                <p class="text-[0.86rem] text-muted">Keep API access details organised by recording assigned owners, usage information, and access status.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">SHA-256 hashed</span>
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
                                    <td class="font-sans">billing-team@company.example</td>
                                    <td class="font-sans">Invoice summarization service</td>
                                    <td>prod</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">Active</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">ms_live_••••3f18</td>
                                    <td class="font-sans">ml-ops@company.example</td>
                                    <td class="font-sans">Internal evaluation workflow</td>
                                    <td>prod</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">Active</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">ms_stg_••••7c09</td>
                                    <td class="font-sans">dev-platform@company.example</td>
                                    <td class="font-sans">Staging IDE integration key</td>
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
                                <img src="{{ asset('images/modules/inference-request-history.png') }}" alt="Request History and Tracking" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">Request History and Tracking</h3>
                                <p class="text-[0.86rem] text-muted">Keep a record of API requests, including their associated models, dates, response status, and processing times.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">Illustrative log format</span>
                    </div>
                    <div class="mt-6 overflow-x-auto rounded-xl border border-line">
                        <table class="data-table w-full min-w-[42rem]">
                            <thead>
                                <tr>
                                    <th>Request ID</th>
                                    <th>Model</th>
                                    <th>Environment</th>
                                    <th>Record Type</th>
                                    <th>HTTP Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-text">req_example_001</td>
                                    <td class="text-accent-ink">meta-llama/llama-3.3-70b-instruct</td>
                                    <td>production</td>
                                    <td>Chat completion</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">200 OK</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">req_example_002</td>
                                    <td class="text-accent-ink">mistralai/codestral-22b</td>
                                    <td>production</td>
                                    <td>Code completion</td>
                                    <td><span class="badge badge-ok text-[0.65rem]">200 OK</span></td>
                                </tr>
                                <tr>
                                    <td class="text-text">req_example_003</td>
                                    <td class="text-accent-ink">qwen/qwen2.5-vl-72b-instruct</td>
                                    <td>staging</td>
                                    <td>Vision analysis</td>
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
                                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-accent-ink"/> Automated parameter validation before deployment</li>
                                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-accent-ink"/> Explicit timeout, retry, and rate-limit fields</li>
                                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-accent-ink"/> Automatic revision numbering on updates</li>
                            </ul>
                        </div>
                        <pre class="code rounded-xl border border-line bg-bg-raised p-4"><code>{
  <span class="tok-f">"endpoint"</span>: <span class="tok-s">"chat-completions-prod"</span>,
  <span class="tok-f">"model"</span>: <span class="tok-s">"meta-llama/llama-3.3-70b-instruct"</span>,
  <span class="tok-f">"temperature"</span>: <span class="tok-n">0.2</span>,
  <span class="tok-f">"top_p"</span>: <span class="tok-n">0.9</span>,
  <span class="tok-f">"max_tokens"</span>: <span class="tok-n">2048</span>,
  <span class="tok-f">"timeout_ms"</span>: <span class="tok-n">15000</span>,
  <span class="tok-f">"retry_attempts"</span>: <span class="tok-n">2</span>
}</code></pre>
                    </div>
                </div>

                <!-- 06 Analytics Panel -->
                <div id="pp-analytics" role="tabpanel" aria-labelledby="pt-analytics" class="p-6 lg:p-8" hidden>
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1.5">
                                <img src="{{ asset('images/modules/usage-performance-dashboard.png') }}" alt="Usage and Performance Tracking" class="h-full w-full object-contain" loading="lazy">
                            </span>
                            <div>
                                <h3 class="text-lg font-semibold text-text">Usage and Performance Tracking</h3>
                                <p class="text-[0.86rem] text-muted">Monitor API requests, model activity, and service performance through one dashboard.</p>
                            </div>
                        </div>
                        <span class="badge font-mono">Live in console</span>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-xl border border-line bg-bg-raised p-4">
                            <p class="mono-label">Request Volume Tracking</p>
                            <p class="mt-2 text-lg font-semibold text-text">Real-time request volumes</p>
                            <p class="mt-1 text-[0.78rem] text-muted">Aggregated from logged workspace records</p>
                        </div>
                        <div class="rounded-xl border border-line bg-bg-raised p-4">
                            <p class="mono-label">Response Status Mix</p>
                            <p class="mt-2 text-lg font-semibold text-text">HTTP 2xx / 4xx / 5xx</p>
                            <p class="mt-1 text-[0.78rem] text-muted">Filterable breakdown by model and route</p>
                        </div>
                        <div class="rounded-xl border border-line bg-bg-raised p-4">
                            <p class="mono-label">Latency &amp; Token Logs</p>
                            <p class="mt-2 text-lg font-semibold text-text">Per-model summaries</p>
                            <p class="mt-1 text-[0.78rem] text-muted">Calculated automatically with CSV export</p>
                        </div>
                    </div>
                    <div class="mt-5 rounded-xl border border-line bg-bg-raised p-4" aria-label="Illustrative analytics chart layout">
                        <div class="mb-2 flex items-center justify-between text-[0.72rem] text-faint font-mono">
                            <span>Illustrative analytics layout (live workspace telemetry in authenticated console)</span>
                            <span>14-day view</span>
                        </div>
                        <svg viewBox="0 0 700 145" class="h-36 w-full" role="img" aria-label="Illustrative 14-day bar and trend chart layout">
                            <line x1="20" y1="18" x2="680" y2="18" stroke="var(--line)" stroke-width="1"/>
                            <line x1="20" y1="62" x2="680" y2="62" stroke="var(--line)" stroke-width="1"/>
                            <line x1="20" y1="106" x2="680" y2="106" stroke="var(--line)" stroke-width="1"/>
                            <line x1="20" y1="130" x2="680" y2="130" stroke="var(--line-strong)" stroke-width="1"/>
                            @php
                                $bars = [38, 46, 42, 58, 62, 54, 68, 76, 66, 80, 88, 78, 92, 98];
                            @endphp
                            @foreach ($bars as $i => $h)
                                <rect x="{{ 34 + $i * 46 }}" y="{{ 130 - $h }}" width="28" height="{{ $h }}" rx="4"
                                      class="{{ $i >= 12 ? 'fill-accent' : 'fill-surface-3' }}"/>
                            @endforeach
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
