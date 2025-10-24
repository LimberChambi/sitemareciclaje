<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>BasureroInt — Inicio</title>
        <style>
            :root{
                --bg:#0b1220;
                --card:#0f1724;
                --muted:#9aa4b2;
                --accent:#10b981; /* verde */
                --glass: rgba(255,255,255,0.03);
            }
            *{box-sizing:border-box}
            body{margin:0;font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; background:linear-gradient(180deg,var(--bg), #081020);color:#e6eef6;-webkit-font-smoothing:antialiased}
            .site-header{display:flex;justify-content:space-between;align-items:center;padding:18px 28px;background:transparent}
            .brand{font-weight:700;color:#fff;text-decoration:none;font-size:18px}
            .nav-actions a{color:var(--muted);text-decoration:none;margin-left:16px}
            .hero{max-width:1200px;margin:48px auto 24px;padding:36px;border-radius:14px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));box-shadow:0 8px 30px rgba(2,6,23,0.6);display:flex;gap:28px}
            .hero-left{flex:1;padding:18px}
            .hero-right{width:380px;padding:18px;border-radius:10px;background:var(--glass);border:1px solid rgba(255,255,255,0.03)}
            h1{font-size:36px;margin:0 0 12px;color:#fff}
            p.lead{color:var(--muted);margin:0 0 18px;line-height:1.5}
            .cta{display:inline-block;padding:10px 16px;border-radius:8px;background:var(--accent);color:#063; font-weight:600; text-decoration:none}
            .secondary{display:inline-block;padding:10px 16px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted);text-decoration:none;margin-left:12px}
            .features{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:20px}
            .card{background:rgba(255,255,255,0.02);padding:14px;border-radius:10px;border:1px solid rgba(255,255,255,0.02)}
            .card h3{margin:0 0 6px;font-size:15px;color:#fff}
            .card p{margin:0;color:var(--muted);font-size:13px}
            footer{max-width:1200px;margin:28px auto;padding:18px;color:var(--muted);text-align:center}

            /* Responsive */
            @media (max-width:900px){.hero{flex-direction:column}.hero-right{width:100%}.features{grid-template-columns:1fr}}
        </style>
    </head>
    <body>
        <header class="site-header">
            <a class="brand" href="/">BasureroInt</a>
            <nav class="nav-actions">
                @auth
                    <a href="{{ route('home') }}">Panel</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" style="background:none;border:none;color:var(--muted);margin-left:12px;cursor:pointer">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}">Registrarse</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main>
            <section class="hero" role="region" aria-label="Presentación">
                <div class="hero-left">
                    <h1>Transforma residuos en valor para tu comunidad</h1>
                    <p class="lead">Registra basureros, sube evidencias de reciclaje y canjea recompensas. BasureroInt ayuda a conectar ciudadanos, recolectores y autoridades para mejorar la gestión de residuos.</p>

                    <div>
                        @auth
                            <a class="cta" href="{{ route('evidences.create') }}">Subir evidencia</a>
                            <a class="secondary" href="{{ route('user.recompensas') }}">Ver recompensas</a>
                        @else
                            <a class="cta" href="{{ route('register') }}">Crear cuenta gratis</a>
                            <a class="secondary" href="{{ route('login') }}">Iniciar sesión</a>
                        @endauth
                    </div>

                    <div class="features">
                        <div class="card"><h3>Retos</h3><p>Participa en retos comunitarios y gana puntos por reciclar correctamente.</p></div>
                        <div class="card"><h3>Insignias</h3><p>Muestra tu compromiso con insignias por hitos alcanzados.</p></div>
                        <div class="card"><h3>Recompensas</h3><p>Canjea tus puntos por beneficios y descuentos locales.</p></div>
                    </div>
                </div>

                <aside class="hero-right" aria-label="Resumen">
                    <h3 style="margin-top:0;color:#fff">¿Cómo funciona?</h3>
                    <p style="color:var(--muted);font-size:14px;line-height:1.5">1) Crea una cuenta — 2) Registra basureros o encuentra uno cercano — 3) Sube evidencia del reciclaje y obtén puntos — 4) Canjea recompensas.</p>

                    <hr style="border:none;border-top:1px solid rgba(255,255,255,0.03);margin:12px 0">

                    <h4 style="color:#fff;margin:8px 0 6px">Beneficios</h4>
                    <ul style="color:var(--muted);font-size:13px;padding-left:18px;margin:0">
                        <li>Fomentar reciclaje responsable</li>
                        <li>Reconocer a recolectores y ciudadanos</li>
                        <li>Reducir residuos en vertederos</li>
                    </ul>
                </aside>
            </section>

            <section style="max-width:1200px;margin:18px auto;padding:0 18px">
                <h2 style="color:#fff;margin-bottom:12px">Explora</h2>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">
                    <a class="card" href="{{ route('user.retos') }}"><h3>Retos</h3><p style="color:var(--muted)">Ver y participar en retos.</p></a>
                    <a class="card" href="{{ route('user.insignias') }}"><h3>Insignias</h3><p style="color:var(--muted)">Consulta tus insignias ganadas.</p></a>
                    <a class="card" href="{{ route('user.basureros') }}"><h3>Mis Basureros</h3><p style="color:var(--muted)">Registra y administra tus basureros</p></a>
                </div>
            </section>
        </main>

        <footer>
            © {{ date('Y') }} BasureroInt — Hecho por tu comunidad
        </footer>
    </body>
</html>
