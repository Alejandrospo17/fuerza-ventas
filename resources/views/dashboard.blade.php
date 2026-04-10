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
            --surface: rgba(255, 255, 255, 0.92);
            --surface-solid: #ffffff;
            --surface-soft: #f8fbff;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --text: #0f172a;
            --text-soft: #64748b;
            --primary: #2563eb;
            --primary-dark: #0f172a;
            --primary-soft: #eff6ff;
            --success: #166534;
            --success-bg: #dcfce7;
            --danger: #991b1b;
            --danger-bg: #fee2e2;
            --shadow-lg: 0 24px 60px rgba(15, 23, 42, 0.10);
            --shadow-md: 0 14px 34px rgba(15, 23, 42, 0.08);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --radius-md: 16px;
            --radius-sm: 12px;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.08), transparent 20%),
                radial-gradient(circle at bottom right, rgba(15, 23, 42, 0.05), transparent 24%),
                linear-gradient(180deg, #f8fbff 0%, #f3f6fb 100%);
            color: var(--text);
        }

        .dashboard-wrapper {
            padding: 24px;
        }

        .dashboard-shell {
            width: min(1700px, 100%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 380px minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        .dashboard-sidebar {
            position: sticky;
            top: 24px;
            display: grid;
            gap: 18px;
        }

        .glass-card {
            background: var(--surface);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(10px);
        }

        .sidebar-top {
            padding: 22px;
            display: grid;
            gap: 18px;
        }

        .brand-box h1 {
            font-size: 28px;
            color: var(--primary-dark);
            margin-bottom: 6px;
        }

        .brand-box p {
            font-size: 14px;
            line-height: 1.7;
            color: var(--text-soft);
        }

        .user-card {
            display: grid;
            gap: 12px;
            padding: 16px;
            border-radius: 18px;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
            color: #ffffff;
        }

        .user-card span {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.72);
        }

        .user-card strong {
            font-size: 18px;
            line-height: 1.4;
        }

        .user-card small {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
            word-break: break-word;
        }

        .logout-form {
            width: 100%;
        }

        .btn-logout {
            width: 100%;
            min-height: 46px;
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

        .sidebar-hero {
            padding: 22px;
            display: grid;
            gap: 14px;
            background: linear-gradient(145deg, #0f172a 0%, #1d4ed8 100%);
            color: #ffffff;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
        }

        .sidebar-hero h2 {
            font-size: 28px;
            line-height: 1.1;
        }

        .sidebar-hero p {
            font-size: 14px;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.84);
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .hero-btn {
            min-height: 42px;
            padding: 0 14px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .25s ease;
            border: none;
            cursor: pointer;
        }

        .hero-btn.primary {
            background: #ffffff;
            color: #0f172a;
        }

        .hero-btn.secondary {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .hero-btn:hover {
            transform: translateY(-1px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .stat-card {
            padding: 18px;
            border-radius: 18px;
            background: var(--surface-solid);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
        }

        .stat-card span {
            display: block;
            font-size: 12px;
            color: var(--text-soft);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-card strong {
            display: block;
            font-size: 30px;
            line-height: 1;
            margin-bottom: 8px;
            color: var(--primary-dark);
        }

        .stat-card p {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-soft);
        }

        .dashboard-main {
            display: grid;
            gap: 18px;
            min-width: 0;
        }

        .workspace-status {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .info-pill {
            min-height: 40px;
            padding: 0 14px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            background: #f8fafc;
            color: #334155;
            border: 1px solid var(--border);
        }

        .info-pill.primary {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: #bfdbfe;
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

        .tabs-panel {
            padding: 22px;
        }

        .tabs-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .tabs-head h3 {
            font-size: 24px;
            color: var(--primary-dark);
            margin-bottom: 6px;
        }

        .tabs-head p {
            font-size: 14px;
            line-height: 1.7;
            color: var(--text-soft);
            max-width: 780px;
        }

        .workspace-chip {
            min-height: 42px;
            padding: 0 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .dashboard-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .dashboard-tab-btn {
            min-height: 44px;
            padding: 0 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: #334155;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .dashboard-tab-btn:hover {
            transform: translateY(-1px);
        }

        .dashboard-tab-btn.active {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.20);
        }

        .dashboard-tab-content {
            display: none;
        }

        .dashboard-tab-content.active {
            display: block;
        }

        .module-shell {
            border-radius: 24px;
            border: 1px solid #dbe6f3;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.88) 0%, rgba(248, 251, 255, 1) 100%);
            min-height: 720px;
            padding: 20px;
            overflow: hidden;
        }

        #salesApp {
            min-height: 680px;
        }

        .activity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .activity-card {
            padding: 18px;
            border-radius: 22px;
            background: #fbfdff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
        }

        .activity-card__head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .activity-card__head h4 {
            font-size: 20px;
            color: var(--primary-dark);
            margin-bottom: 4px;
        }

        .activity-card__head p {
            font-size: 13px;
            color: var(--text-soft);
        }

        .count-chip {
            min-width: 42px;
            height: 42px;
            padding: 0 12px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 800;
            font-size: 14px;
        }

        .activity-list {
            display: grid;
            gap: 12px;
            max-height: 520px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .activity-list::-webkit-scrollbar {
            width: 8px;
        }

        .activity-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        .activity-item {
            padding: 16px;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: #ffffff;
            display: grid;
            gap: 8px;
        }

        .activity-item strong {
            font-size: 15px;
            color: var(--text);
        }

        .activity-item p {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-soft);
            word-break: break-word;
        }

        .badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .status-badge,
        .email-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            max-width: 100%;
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
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .empty-box {
            padding: 20px;
            border-radius: 16px;
            border: 1px dashed var(--border-strong);
            background: #f8fafc;
            text-align: center;
            color: var(--text-soft);
            font-size: 14px;
        }

        @media (max-width: 1280px) {
            .dashboard-shell {
                grid-template-columns: 340px minmax(0, 1fr);
            }
        }

        @media (max-width: 1100px) {
            .dashboard-shell {
                grid-template-columns: 1fr;
            }

            .dashboard-sidebar {
                position: static;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .activity-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .dashboard-wrapper {
                padding: 16px;
            }

            .tabs-panel,
            .sidebar-top,
            .stat-card,
            .activity-card {
                padding: 18px;
            }

            .tabs-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .sidebar-hero h2 {
                font-size: 24px;
            }


            .module-shell {
                min-height: 520px;
                padding: 14px;
            }

            #salesApp {
                min-height: 480px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="dashboard-wrapper">
        <div class="dashboard-shell">
            <aside class="dashboard-sidebar">
                <section class="glass-card sidebar-top">
                    <div class="brand-box">
                        <h1>Fuerza Ventas</h1>
                        <p>
                            Panel principal del sistema con acceso rápido al resumen general
                            y al área principal de operación.
                        </p>
                    </div>

                    <div class="user-card">
                        <span>Sesión activa</span>
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="btn-logout">Cerrar sesión</button>
                    </form>
                </section>

                {{-- <section class="sidebar-hero">
                    <h2>Administra lotes y vendedores en una sola vista</h2>
                    <p>
                        Ahora el panel se organiza por pestañas para separar claramente
                        la operación del módulo y la actividad reciente.
                    </p>

                    <div class="hero-actions">
                        <button type="button" class="hero-btn primary js-open-tab" data-tab="tab-module">
                            Ir al módulo
                        </button>

                        <button type="button" class="hero-btn secondary js-open-tab" data-tab="tab-activity">
                            Ver actividad
                        </button>
                    </div>
                </section> --}}

                <section class="stats-grid">
                    <article class="stat-card">
                        <span>Lotes registrados</span>
                        <strong>{{ $stats['total_lots'] }}</strong>
                        <p>Total de lotes creados en el sistema.</p>
                    </article>

                    <article class="stat-card">
                        <span>Lotes activos</span>
                        <strong>{{ $stats['active_lots'] }}</strong>
                        <p>Lotes disponibles para asignación.</p>
                    </article>

                    <article class="stat-card">
                        <span>Vendedores</span>
                        <strong>{{ $stats['total_vendors'] }}</strong>
                        <p>Total de vendedores almacenados.</p>
                    </article>

                    <article class="stat-card">
                        <span>Disponibilidad</span>
                        <strong>OK</strong>
                        <p>Sistema operativo y listo para trabajar.</p>
                    </article>
                </section>
            </aside>

            <main class="dashboard-main">
                @if (session('success'))
                    <div class="flash-success">
                        {{ session('success') }}
                    </div>
                @endif

                <section class="glass-card tabs-panel">
                    <div class="tabs-head">
                        <div>
                            <h3>Operación del sistema</h3>
                            <p>
                                Cambia entre la vista del módulo principal y la actividad reciente
                                sin alargar innecesariamente el dashboard.
                            </p>
                        </div>

                        <span class="workspace-chip">Laravel + Vue</span>
                    </div>

                    <div class="dashboard-tabs">
                        <button type="button" class="dashboard-tab-btn active" data-tab="tab-module">
                            Ir al módulo
                        </button>

                        <button type="button" class="dashboard-tab-btn" data-tab="tab-activity">
                            Ver actividad
                        </button>
                    </div>

                    <div id="tab-module" class="dashboard-tab-content active">
                        <div class="module-shell">
                            <div id="salesApp" data-lots-url="{{ url('/api/lots') }}"
                                data-vendors-url="{{ url('/api/vendors') }}"
                                data-import-url="{{ url('/api/vendors/import') }}">
                            </div>
                        </div>
                    </div>

                    <div id="tab-activity" class="dashboard-tab-content">
                        <div class="activity-grid">
                            <article class="activity-card">
                                <div class="activity-card__head">
                                    <div>
                                        <h4>Últimos lotes</h4>
                                        <p>Actividad reciente del módulo de lotes</p>
                                    </div>

                                    <span class="count-chip">{{ $stats['total_lots'] }}</span>
                                </div>

                                <div class="activity-list">
                                    @forelse ($stats['last_lots'] as $lot)
                                        <div class="activity-item">
                                            <strong>{{ $lot->name }}</strong>
                                            <p>{{ $lot->identifier ?: 'Sin identificador' }}</p>
                                            <p>{{ $lot->address ?: 'Sin dirección registrada' }}</p>

                                            <div class="badge-row">
                                                <span class="status-badge {{ $lot->is_active ? 'active' : 'inactive' }}">
                                                    {{ $lot->is_active ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="empty-box">
                                            Aún no hay lotes registrados.
                                        </div>
                                    @endforelse
                                </div>
                            </article>

                            <article class="activity-card">
                                <div class="activity-card__head">
                                    <div>
                                        <h4>Últimos vendedores</h4>
                                        <p>Actividad reciente del módulo de vendedores</p>
                                    </div>

                                    <span class="count-chip">{{ $stats['total_vendors'] }}</span>
                                </div>

                                <div class="activity-list">
                                    @forelse ($stats['last_vendors'] as $vendor)
                                        <div class="activity-item">
                                            <strong>{{ $vendor->name }}</strong>
                                            <p>{{ $vendor->lot?->name ?? 'Sin lote asignado' }}</p>

                                            <div class="badge-row">
                                                <span class="email-badge">
                                                    {{ $vendor->email ?: 'Sin correo' }}
                                                </span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="empty-box">
                                            Aún no hay vendedores registrados.
                                        </div>
                                    @endforelse
                                </div>
                            </article>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
@endsection

@section('customjs')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = document.querySelectorAll('.dashboard-tab-btn');
            const heroButtons = document.querySelectorAll('.js-open-tab');
            const tabContents = document.querySelectorAll('.dashboard-tab-content');

            const openTab = (tabId) => {
                tabButtons.forEach((button) => {
                    button.classList.toggle('active', button.dataset.tab === tabId);
                });

                tabContents.forEach((content) => {
                    content.classList.toggle('active', content.id === tabId);
                });
            };

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    openTab(button.dataset.tab);
                });
            });

            heroButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    openTab(button.dataset.tab);

                    const panel = document.querySelector('.tabs-panel');
                    if (panel) {
                        panel.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endsection
