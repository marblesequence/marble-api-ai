<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <title>cPanel Migration Runner | MarbleSequence</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f5;
            color: #1a2420;
            line-height: 1.5;
            padding: 24px 16px;
        }
        .wrap { max-width: 980px; margin: 0 auto; }
        .card {
            background: #ffffff;
            border: 1px solid #dfe5e2;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(10, 28, 22, 0.05);
            overflow: hidden;
            margin-bottom: 18px;
        }
        .hero {
            background: linear-gradient(135deg, #146553 0%, #0c3d33 60%, #082720 100%);
            color: #fff;
            padding: 24px 28px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            border-radius: 14px;
            margin-bottom: 18px;
        }
        .hero h1 { margin: 0; font-size: 1.45rem; font-weight: 800; letter-spacing: -0.02em; }
        .hero p { margin: 4px 0 0; font-size: 0.87rem; color: rgba(255,255,255,0.78); }
        .hero-links { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .btn-primary { background: #187f65; color: #fff; }
        .btn-primary:hover { background: #146553; }
        .btn-secondary { background: #fff; color: #1a2420; border-color: #cfd7d3; }
        .btn-secondary:hover { background: #eff2f0; }
        .btn-ghost-light { background: rgba(255,255,255,0.12); color: #fff; border-color: rgba(255,255,255,0.28); padding: 8px 14px; font-size: 0.82rem; }
        .btn-ghost-light:hover { background: rgba(255,255,255,0.2); }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; padding: 18px 22px; align-items: center; }
        .actions form { margin: 0; }
        .kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-bottom: 18px; }
        .kpi { background: #fff; border: 1px solid #dfe5e2; border-radius: 12px; padding: 16px 18px; }
        .kpi-label { font-size: 0.74rem; font-weight: 600; color: #64706a; text-transform: uppercase; letter-spacing: 0.04em; }
        .kpi-value { margin-top: 4px; font-size: 1.55rem; font-weight: 800; color: #1a2420; font-variant-numeric: tabular-nums; }
        .kpi-value.pending { color: #b45309; }
        .kpi-value.ok { color: #146553; }
        .alert { padding: 13px 18px; border-radius: 10px; font-size: 0.87rem; font-weight: 500; margin-bottom: 16px; border: 1px solid; }
        .alert-ok { background: #ebf8f2; border-color: #b7e4d0; color: #114c3c; }
        .alert-err { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .card-head { padding: 13px 20px; border-bottom: 1px solid #e5eae7; font-size: 0.88rem; font-weight: 700; display: flex; justify-content: space-between; align-items: center; background: #fafbfa; }
        pre { margin: 0; padding: 16px 20px; background: #0c1210; color: #d7f2e7; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 0.81rem; overflow-x: auto; white-space: pre-wrap; }
        table { width: 100%; border-collapse: collapse; font-size: 0.84rem; }
        th, td { text-align: left; padding: 11px 20px; border-bottom: 1px solid #edf1ef; }
        th { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64706a; background: #f6f8f7; }
        tr:last-child td { border-bottom: 0; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 0.8rem; }
        .badge { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 0.72rem; font-weight: 700; }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-warn { background: #fef3c7; color: #92400e; }
        .badge-err { background: #fee2e2; color: #991b1b; }
        .lock-wrap { max-width: 440px; margin: 72px auto; }
        .lock-body { padding: 28px; }
        label { display: block; font-size: 0.8rem; font-weight: 600; color: #3d4a44; margin-bottom: 6px; }
        input[type="password"], input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #c6d0cb;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.88rem;
            margin-bottom: 14px;
        }
        input:focus { outline: none; border-color: #187f65; box-shadow: 0 0 0 3px rgba(24,127,101,0.16); }
    </style>
</head>
<body>
    @if (! $unlocked)
        <div class="lock-wrap">
            <div class="card">
                <div style="background:#14201c; color:#fff; padding:22px 28px;">
                    <h1 style="margin:0; font-size:1.25rem; font-weight:800;">cPanel Migration Runner</h1>
                    <p style="margin:4px 0 0; font-size:0.84rem; color:rgba(255,255,255,0.72);">MarbleSequence — Standalone Deployment Tool</p>
                </div>
                <div class="lock-body">
                    @if ($tokenError)
                        <div class="alert alert-err">{{ $tokenError }}</div>
                    @endif
                    <form method="GET" action="{{ route('cpanel.migrations.show') }}">
                        <label for="token">Deployment Token (<code>DEPLOY_MIGRATE_TOKEN</code>)</label>
                        <input id="token" name="token" type="password" placeholder="Enter DEPLOY_MIGRATE_TOKEN from .env" required autofocus>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Unlock Migration Console</button>
                    </form>
                    <p style="margin:14px 0 0; font-size:0.77rem; color:#64706a;">
                        This page runs without database sessions so you can initialize a fresh cPanel MySQL database before any tables exist.
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="wrap">
            <header class="hero">
                <div>
                    <h1>cPanel Database Migration Runner</h1>
                    <p>
                        Driver: <strong>{{ strtoupper($inspection['driver']) }}</strong>
                        &nbsp;|&nbsp; Host: <strong>{{ $inspection['host'] }}</strong>
                        &nbsp;|&nbsp; DB: <strong>{{ $inspection['database'] }}</strong>
                    </p>
                </div>
                <div class="hero-links">
                    <a href="{{ url('/') }}" class="btn btn-ghost-light">Public Site</a>
                    <a href="{{ url('/login') }}" class="btn btn-ghost-light">Admin Login</a>
                </div>
            </header>

            @if (! $inspection['connected'])
                <div class="alert alert-err">
                    <strong>Database Connection Failed:</strong> {{ $inspection['error'] }}
                </div>
            @endif

            @if ($statusMessage)
                <div class="alert {{ $isError ? 'alert-err' : 'alert-ok' }}">
                    {{ $statusMessage }}
                </div>
            @endif

            <div class="card">
                <div class="card-head">
                    <span>Deployment Actions</span>
                    @if ($inspection['connected'])
                        <span class="badge badge-ok">DB Connected</span>
                    @else
                        <span class="badge badge-err">DB Disconnected</span>
                    @endif
                </div>
                <div class="actions">
                    <form method="POST" action="{{ route('cpanel.migrations.run') }}">
                        <input type="hidden" name="token" value="{{ $token }}">
                        <button type="submit" class="btn btn-primary">Run Migrations</button>
                    </form>
                    <form method="POST" action="{{ route('cpanel.migrations.seed') }}">
                        <input type="hidden" name="token" value="{{ $token }}">
                        <button type="submit" class="btn btn-secondary">Run Seeder</button>
                    </form>
                    <form method="POST" action="{{ route('cpanel.migrations.cache-clear') }}">
                        <input type="hidden" name="token" value="{{ $token }}">
                        <button type="submit" class="btn btn-secondary">Clear Caches</button>
                    </form>
                    <a href="{{ route('cpanel.migrations.show', ['token' => $token]) }}" class="btn btn-secondary" style="margin-left:auto;">Refresh Status</a>
                </div>
            </div>

            <div class="kpis">
                <div class="kpi">
                    <div class="kpi-label">Total Migration Files</div>
                    <div class="kpi-value">{{ $inspection['summary']['total'] }}</div>
                </div>
                <div class="kpi">
                    <div class="kpi-label">Applied (Ran)</div>
                    <div class="kpi-value ok">{{ $inspection['summary']['ran'] }}</div>
                </div>
                <div class="kpi">
                    <div class="kpi-label">Pending</div>
                    <div class="kpi-value {{ $inspection['summary']['pending'] > 0 ? 'pending' : '' }}">{{ $inspection['summary']['pending'] }}</div>
                </div>
                <div class="kpi">
                    <div class="kpi-label">Latest Batch</div>
                    <div class="kpi-value">#{{ $inspection['summary']['latest_batch'] }}</div>
                </div>
            </div>

            @if ($output !== null)
                <div class="card">
                    <div class="card-head"><span>Artisan Output</span></div>
                    <pre>{{ $output }}</pre>
                </div>
            @endif

            <div class="card">
                <div class="card-head">
                    <span>Migration Status</span>
                    <span class="badge {{ $inspection['summary']['pending'] > 0 ? 'badge-warn' : 'badge-ok' }}">
                        {{ $inspection['summary']['pending'] > 0 ? $inspection['summary']['pending'].' pending' : 'Up to date' }}
                    </span>
                </div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Migration File</th>
                                <th>Status</th>
                                <th>Batch</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inspection['migrations'] as $m)
                                <tr>
                                    <td class="mono">{{ $m['name'] }}</td>
                                    <td>
                                        @if ($m['ran'])
                                            <span class="badge badge-ok">Ran</span>
                                        @else
                                            <span class="badge badge-warn">Pending</span>
                                        @endif
                                    </td>
                                    <td class="mono">{{ $m['batch'] ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</body>
</html>
