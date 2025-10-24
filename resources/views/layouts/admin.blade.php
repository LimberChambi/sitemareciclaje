<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: #eef6f2; font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
        .sidebar {
            background: linear-gradient(180deg, #0b2f1a 0%, #153b22 100%);
            color: #fff;
            width: 240px;
            min-height: 100vh;
            box-shadow: 2px 0 12px rgba(0,0,0,0.06);
        }
        .sidebar .title {
            font-size: 1.6rem;
            font-weight: 700;
            padding: 28px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .sidebar nav ul { list-style: none; padding: 0; margin: 0; }
        .sidebar nav ul li { margin-bottom: 8px; }
        .sidebar nav ul li a {
            display: block;
            padding: 10px 16px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            transition: background 0.2s;
        }
        .sidebar nav ul li a:hover {
            background: rgba(255,255,255,0.04);
        }
        .sidebar .logout { padding: 20px; border-top: 1px solid rgba(255,255,255,0.04); }
        .sidebar .logout button { width: 100%; padding: 10px; background: #1f7a3a; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; }
        .sidebar .logout button:hover { background: #145225; }
        /* stat card */
        .stat-card { background:#fff;border-radius:10px;padding:18px;box-shadow:0 10px 20px rgba(2,6,23,0.06); }
        .stat-card .label { color:#6b7280;font-size:13px }
        .stat-card .value { font-size:22px;font-weight:700;color:#052e16;margin-top:6px }
        .main-content { flex:1;background:transparent;padding:32px }
    </style>
</head>
<body>
    <div style="display: flex; min-height: 100vh;">
        <div class="sidebar">
            <div style="padding:18px;display:flex;align-items:center;gap:12px;border-bottom:1px solid rgba(255,255,255,0.04)">
                <a href="/" title="RECYGO">
                    <div style="width:50px;height:50px;border-radius:50%;background:rgba(255,255,255,0.06);display:flex;align-items:center;justify-content:center;overflow:hidden">
                        <img src="/images/logo.png" alt="RECYGO" title="RECYGO" style="width:44px;height:44px;object-fit:cover;display:block" onerror="this.style.display='none'">
                    </div>
                </a>
                <div style="color:#fff;font-weight:700">RECYGO</div>
            </div>
            <nav>
                <ul>
                    <li><a href="/admin/dashboard">Panel</a></li>
                    <li><a href="/admin/users">Usuarios</a></li>
                    <li><a href="/admin/recompensas">Recompensas</a></li>
                    <li><a href="/admin/insignias">Insignias</a></li>
                    <li><a href="/admin/evidences/users">Evidencias</a></li>
                    <li><a href="/admin/basureros">Basureros</a></li>
                </ul>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        </div>
        <div class="main-content">
            <!-- espacio para mensajes -->
            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>
