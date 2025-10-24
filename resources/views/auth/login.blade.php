<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Iniciar sesión — BasureroInt</title>
    <style>
      :root{--bg:#f3f6f8;--panel:#ffffff;--muted:#6b7280;--accent:#163615}
      *{box-sizing:border-box}
      body{margin:0;font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;background:linear-gradient(180deg,#eaf2ea,#f6fbf6);min-height:100vh;display:flex;align-items:center;justify-content:center}
      .login-card{width:360px;background:var(--panel);border-radius:12px;box-shadow:0 10px 30px rgba(17,24,39,0.08);padding:28px;text-align:center}
  .logo-wrap{width:96px;height:96px;margin:-72px auto 8px;background:linear-gradient(180deg,#f0faf0,#e6f5e6);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(2,8,23,0.06);overflow:hidden}
  .logo-wrap img{width:100%;height:100%;object-fit:cover;display:block}
      h1{margin:6px 0 2px;font-size:18px;color:#0f1724}
      p.lead{margin:0 0 16px;color:var(--muted);font-size:13px}
      form{display:block;text-align:left;margin-top:8px}
      label{display:block;font-size:12px;color:var(--muted);margin-bottom:6px}
      input[type=text], input[type=password]{width:100%;padding:10px 12px;border-radius:8px;border:1px solid #e6eef6;background:#fbfffb;margin-bottom:12px}
      .actions{display:flex;align-items:center;justify-content:space-between;margin-top:8px}
      button[type=submit]{background:var(--accent);color:#fff;padding:10px 14px;border-radius:8px;border:none;font-weight:600;cursor:pointer}
      .muted-link{color:var(--muted);font-size:13px;text-decoration:none}
      .error{color:#b91c1c;font-size:13px;margin-bottom:8px}
      .checkbox{display:flex;align-items:center;gap:8px;color:var(--muted);font-size:13px}
      .note{margin-top:12px;font-size:12px;color:var(--muted)}
      @media (max-width:420px){.login-card{width:92vw;padding:18px}}
    </style>
  </head>
  <body>
    <div class="login-card">
      <div class="logo-wrap">
        <!-- Pon aquí tu logo en public/images/logo.png -->
        <img src="/images/logo.png" alt="RECYGO" title="RECYGO" onerror="this.style.display='none'">
      </div>
      <h1>Iniciar sesión</h1>
      <p class="lead">Ingresa tu correo y contraseña para acceder al sistema</p>

      @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div>
          <label for="email">Email</label>
          <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div>
          <label for="password">Contraseña</label>
          <input id="password" type="password" name="password" required>
        </div>

        <div class="actions">
          <label class="checkbox"><input type="checkbox" name="remember"> Recuérdame</label>
          <a class="muted-link" href="#">¿Olvidaste tu contraseña?</a>
        </div>

        <div style="margin-top:14px">
          <button type="submit">Iniciar sesión</button>
        </div>
      </form>

  <div class="note">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></div>
    </div>
  </body>
</html>
