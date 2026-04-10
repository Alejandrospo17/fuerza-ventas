@extends('layouts.app')
@section('title', 'Dashboard')

@section('customcss')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #f5f7fb;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-soft: #64748b;
            --primary: #1d4ed8;
            --primary-dark: #0f172a;
            --primary-soft: #eff6ff;
            --success: #166534;
            --success-bg: #dcfce7;
            --danger: #991b1b;
            --danger-bg: #fee2e2;
            --shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --radius-md: 16px;
            --radius-sm: 12px;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.05), transparent 22%),
                linear-gradient(180deg, #f8fbff 0%, #f3f6fb 100%);
            color: var(--text);
        }

        .dashboard-wrapper {
            padding: 32px 20px;
        }

        .dashboard-wrapper {
            padding: 28px 24px;
        }

        .dashboard-shell {
            width: min(1600px, 100%);
            margin: 0 auto;
            display: grid;
            gap: 22px;
        }

        .topbar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 22px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand-box h1 {
            font-size: 30px;
            color: var(--primary-dark);
            margin-bottom: 6px;
        }

        .brand-box p {
            color: var(--text-soft);
            font-size: 14px;
            line-height: 1.7;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-box {
            text-align: center;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            background: var(--surface-soft);
            border: 1px solid var(--border);
        }

        .user-box span {
            display: block;
            font-size: 12px;
            color: var(--text-soft);
            margin-bottom: 4px;
        }

        .user-box strong {
            font-size: 15px;
            color: var(--text);
        }

        .btn-logout {
            height: 46px;
            padding: 0 18px;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: .25s ease;
        }

        .btn-logout:hover {
            transform: translateY(-1px);
        }

        .flash-success {
            padding: 15px 18px;
            border-radius: var(--radius-md);
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #bbf7d0;
            font-size: 14px;
            font-weight: 600;
        }

        .hero-panel {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 65%, #2563eb 100%);
            color: #fff;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow);
            padding: 34px;
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 22px;
            align-items: center;
        }

        .hero-content h2 {
            font-size: 38px;
            line-height: 1.1;
            margin-bottom: 14px;
        }

        .hero-content p {
            max-width: 620px;
            font-size: 15px;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 22px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-primary,
        .btn-secondary {
            min-height: 48px;
            padding: 0 18px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-weight: 700;
            transition: .25s ease;
        }

        .btn-primary {
            color: #0f172a;
            background: #ffffff;
        }

        .btn-secondary {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .btn-primary:hover,
        .btn-secondary:hover {
            transform: translateY(-1px);
        }

        .hero-side {
            display: grid;
            gap: 14px;
        }

        .hero-mini {
            padding: 18px 20px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(8px);
        }

        .hero-mini span {
            display: block;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.72);
            margin-bottom: 6px;
        }

        .hero-mini strong {
            font-size: 17px;
            line-height: 1.5;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 24px;
            text-align: center;
        }

        .stat-panel span {
            display: block;
            font-size: 13px;
            color: var(--text-soft);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .stat-panel strong {
            display: block;
            font-size: 40px;
            line-height: 1;
            margin-bottom: 10px;
            color: var(--primary-dark);
        }

        .stat-panel p {
            font-size: 14px;
            color: var(--text-soft);
            line-height: 1.7;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 24px;
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .panel-head h3 {
            font-size: 22px;
            color: var(--primary-dark);
            margin-bottom: 6px;
        }

        .panel-head p {
            font-size: 14px;
            color: var(--text-soft);
        }

        .panel-count {
            min-width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 800;
            font-size: 16px;
        }

        .list-box {
            display: grid;
            gap: 12px;
        }

        .list-row {
            padding: 16px 18px;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: #fbfdff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .list-row strong {
            display: block;
            font-size: 15px;
            color: var(--text);
            margin-bottom: 5px;
        }

        .list-row p {
            font-size: 13px;
            color: var(--text-soft);
            line-height: 1.6;
        }

        .status-badge,
        .email-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }

        .status-badge.active {
            background: var(--success-bg);
            color: var(--success);
        }

        .status-badge.inactive {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .email-badge {
            background: var(--primary-soft);
            color: var(--primary);
            max-width: 210px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .empty-box {
            padding: 24px;
            border-radius: 16px;
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            color: var(--text-soft);
            text-align: center;
        }

        .module-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow);
            padding: 24px;
        }

        .module-panel h3 {
            font-size: 24px;
            color: var(--primary-dark);
            margin-bottom: 8px;
        }

        .module-panel p {
            color: var(--text-soft);
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .module-shell {
            border-radius: 20px;
            border: 1px dashed #bfd0e3;
            background: linear-gradient(180deg, #fbfdff 0%, #f4f8fc 100%);
            min-height: 220px;
            padding: 20px;
        }

        #salesApp {
            min-height: 180px;
        }

        @media (max-width: 1024px) {

            .hero-panel,
            .stats-row,
            .content-grid {
                grid-template-columns: 1fr;
            }

            .hero-content h2 {
                font-size: 32px;
            }
        }

        @media (max-width: 720px) {
            .dashboard-wrapper {
                padding: 18px 14px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .user-actions {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .user-box {
                width: 100%;
                text-align: center;
            }

            .hero-panel,
            .panel,
            .module-panel,
            .stat-panel {
                padding: 20px;
            }

            .hero-content h2 {
                font-size: 28px;
            }

            .panel-head,
            .list-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .status-badge,
            .email-badge {
                width: 100%;
                max-width: 100%;
            }
        }

        @media (max-width: 720px) {
            .dashboard-wrapper {
                padding: 18px 14px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="dashboard-wrapper">
        <div class="dashboard-shell">
            <header class="topbar">
                <div class="brand-box">
                    <h1>Dashboard</h1>
                    <p>Panel principal del sistema Fuerza Ventas</p>
                </div>

                <div class="user-actions">
                    <div class="user-box">
                        <span>Usuario</span>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-logout">Cerrar sesión</button>
                    </form>
                </div>
            </header>

            @if (session('success'))
                <div class="flash-success">
                    {{ session('success') }}
                </div>
            @endif

            <section class="hero-panel">
                <div class="hero-content">
                    <h2>Administra lotes y vendedores desde un solo lugar</h2>
                    <p>
                        Una vista más limpia, centrada y profesional para trabajar con la información
                        principal del sistema sin sobrecargar la pantalla.
                    </p>

                    <div class="hero-buttons">
                        <a href="#module-lots" class="btn-primary">Ver lotes</a>
                        <a href="#module-vendors" class="btn-secondary">Ver vendedores</a>
                    </div>
                </div>

                <div class="hero-side">
                    <div class="hero-mini">
                        <span>Correo de la sesión</span>
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>

                    <div class="hero-mini">
                        <span>Estado del sistema</span>
                        <strong>Operativo y disponible</strong>
                    </div>
                </div>
            </section>

            <section class="stats-row">
                <article class="stat-panel">
                    <span>Lotes registrados</span>
                    <strong>{{ $stats['total_lots'] }}</strong>
                    <p>Total de lotes creados en el sistema.</p>
                </article>

                <article class="stat-panel">
                    <span>Lotes activos</span>
                    <strong>{{ $stats['active_lots'] }}</strong>
                    <p>Lotes disponibles para asignación.</p>
                </article>

                <article class="stat-panel">
                    <span>Vendedores</span>
                    <strong>{{ $stats['total_vendors'] }}</strong>
                    <p>Total de vendedores almacenados.</p>
                </article>
            </section>

            <section class="content-grid">
                <article class="panel" id="module-lots">
                    <div class="panel-head">
                        <div>
                            <h3>Últimos lotes</h3>
                            <p>Registros recientes del módulo de lotes</p>
                        </div>

                        <span class="panel-count">{{ $stats['total_lots'] }}</span>
                    </div>

                    <div class="list-box">
                        @forelse ($stats['last_lots'] as $lot)
                            <div class="list-row">
                                <div>
                                    <strong>{{ $lot->name }}</strong>
                                    <p>{{ $lot->identifier }}</p>
                                </div>

                                <span class="status-badge {{ $lot->is_active ? 'active' : 'inactive' }}">
                                    {{ $lot->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>
                        @empty
                            <div class="empty-box">
                                Aún no hay lotes registrados.
                            </div>
                        @endforelse
                    </div>
                </article>

                <article class="panel" id="module-vendors">
                    <div class="panel-head">
                        <div>
                            <h3>Últimos vendedores</h3>
                            <p>Registros recientes del módulo de vendedores</p>
                        </div>

                        <span class="panel-count">{{ $stats['total_vendors'] }}</span>
                    </div>

                    <div class="list-box">
                        @forelse ($stats['last_vendors'] as $vendor)
                            <div class="list-row">
                                <div>
                                    <strong>{{ $vendor->name }}</strong>
                                    <p>{{ $vendor->lot?->name ?? 'Sin lote' }}</p>
                                </div>

                                <span class="email-badge">
                                    {{ $vendor->email ?: 'Sin correo' }}
                                </span>
                            </div>
                        @empty
                            <div class="empty-box">
                                Aún no hay vendedores registrados.
                            </div>
                        @endforelse
                    </div>
                </article>
            </section>

            <section class="module-panel">
                <h3>Módulo principal</h3>
                <p>
                    Aquí se montarán los componentes Vue para el CRUD de lotes, el listado de vendedores
                    y la importación desde la API.
                </p>

                <div class="module-shell">
                    <div id="salesApp" data-lots-url="{{ url('/api/lots') }}"
                        data-vendors-url="{{ url('/api/vendors') }}" data-import-url="{{ url('/api/vendors/import') }}">
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
