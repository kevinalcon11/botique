<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Botica San Rafael — Control de Vencimientos')</title>
    <style>
        :root {
            --bg: #f4f7f6;
            --surface: #ffffff;
            --border: #d8e2df;
            --text: #162420;
            --muted: #566862;
            --primary: #0f766e;
            --primary-dark: #0b5650;
            --primary-soft: #e6f4f1;
            --danger: #b42318;
            --danger-bg: #fef3f2;
            --danger-border: #fecdca;
            --warn: #b54708;
            --warn-bg: #fffaeb;
            --warn-border: #fedf89;
            --ok: #067647;
            --ok-bg: #ecfdf3;
            --ok-border: #abefc6;
            --slate: #475467;
            --slate-bg: #f2f4f7;
            --slate-border: #d0d5dd;
            --radius: 10px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        header {
            background: #102a27;
            color: #f8faf9;
            border-bottom: 3px solid var(--primary);
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 0;
        }

        .brand h1 {
            margin: 0;
            font-size: 1.2rem;
            letter-spacing: -0.01em;
        }

        .brand p {
            margin: 2px 0 0;
            font-size: 0.82rem;
            color: #b7d1cc;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        nav a {
            color: #d7e7e4;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 8px 13px;
            border-radius: 7px;
            transition: background 0.15s ease;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        nav a.active {
            background: var(--primary);
            color: #ffffff;
        }

        main {
            padding: 24px 0 48px;
        }

        .page-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 12px;
            margin-bottom: 18px;
        }

        .page-head h2 {
            margin: 0;
            font-size: 1.4rem;
        }

        .subtitle {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 18px;
            font-size: 0.92rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: var(--ok-bg);
            border-color: var(--ok-border);
            color: var(--ok);
        }

        .alert-danger {
            background: var(--danger-bg);
            border-color: var(--danger-border);
            color: var(--danger);
        }

        .alert ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px;
            box-shadow: 0 1px 2px rgba(16, 42, 39, 0.04);
        }

        .kpi-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            font-weight: 600;
        }

        .kpi-value {
            margin-top: 6px;
            font-size: 1.9rem;
            font-weight: 700;
            line-height: 1.1;
        }

        .kpi-note {
            margin-top: 4px;
            font-size: 0.82rem;
            color: var(--muted);
        }

        .kpi-danger .kpi-value { color: var(--danger); }
        .kpi-warn .kpi-value { color: var(--warn); }
        .kpi-primary .kpi-value { color: var(--primary); }

        .panel-section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 2px rgba(16, 42, 39, 0.04);
        }

        .panel-section h3 {
            margin: 0 0 12px;
            font-size: 1.06rem;
        }

        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 4px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 15px;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 7px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #ffffff;
            border-color: var(--border);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--slate-bg);
        }

        .btn-sm {
            padding: 6px 10px;
            font-size: 0.82rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            align-items: end;
        }

        .field label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--text);
        }

        .field input,
        .field select {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid var(--slate-border);
            border-radius: 7px;
            font-size: 0.92rem;
            background: #ffffff;
            color: var(--text);
        }

        .field input:focus,
        .field select:focus {
            outline: 2px solid var(--primary-soft);
            border-color: var(--primary);
        }

        .field small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 0.78rem;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th, td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        th {
            background: #f8fbfa;
            color: var(--muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr:hover {
            background: #fafcfb;
        }

        tr.row-alerta {
            background: #fff8f7;
        }

        .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .badge-en_alerta {
            background: var(--danger-bg);
            color: var(--danger);
            border-color: var(--danger-border);
        }

        .badge-vigente {
            background: var(--ok-bg);
            color: var(--ok);
            border-color: var(--ok-border);
        }

        .badge-sin_umbral {
            background: var(--slate-bg);
            color: var(--slate);
            border-color: var(--slate-border);
        }

        .badge-vencido {
            background: var(--warn-bg);
            color: var(--warn);
            border-color: var(--warn-border);
        }

        .badge-agotado {
            background: #f3f4f6;
            color: #374151;
            border-color: #d1d5db;
        }

        .inline-form {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .inline-form input[type="number"] {
            width: 90px;
            padding: 6px 8px;
            border: 1px solid var(--slate-border);
            border-radius: 6px;
            font-size: 0.85rem;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 24px 12px;
        }

        .question-box {
            background: var(--primary-soft);
            border: 1px solid #b5ded6;
            border-radius: var(--radius);
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 0.92rem;
            color: #0f3f3a;
        }

        footer {
            border-top: 1px solid var(--border);
            padding: 16px 0;
            font-size: 0.82rem;
            color: var(--muted);
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.85rem;
        }

        .link-subtle {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .link-subtle:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="topbar">
                <div class="brand">
                    <h1>Botica «San Rafael»</h1>
                    <p>Control de vencimientos y stock por lote</p>
                </div>
                <nav>
                    <a href="{{ route('panel.index') }}" class="{{ request()->routeIs('panel.index') ? 'active' : '' }}">Panel</a>
                    <a href="{{ route('panel.alertas') }}" class="{{ request()->routeIs('panel.alertas') ? 'active' : '' }}">Alertas</a>
                    <a href="{{ route('medicamentos.index') }}" class="{{ request()->routeIs('medicamentos.*') ? 'active' : '' }}">Medicamentos</a>
                    <a href="{{ route('lotes.index') }}" class="{{ request()->routeIs('lotes.*') ? 'active' : '' }}">Lotes</a>
                    <a href="{{ route('dispensaciones.index') }}" class="{{ request()->routeIs('dispensaciones.*') ? 'active' : '' }}">Dispensaciones</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        @if (session('exito'))
            <div class="alert alert-success" role="status">
                {{ session('exito') }}
            </div>
        @endif

        @if (session('error_regla'))
            <div class="alert alert-danger" role="alert">
                <strong>No se pudo completar la operación:</strong> {{ session('error_regla') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Revisa los datos ingresados:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container">
            Botica «San Rafael» · Sistema de gestión y control de vencimientos de inventario farmacéutico.
        </div>
    </footer>
</body>
</html>
