<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Registrarse — BasureroInt</title>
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
      input[type=text], input[type=email], input[type=password]{width:100%;padding:10px 12px;border-radius:8px;border:1px solid #e6eef6;background:#fbfffb;margin-bottom:12px}
      .actions{display:flex;align-items:center;justify-content:space-between;margin-top:8px}
      button[type=submit]{background:var(--accent);color:#fff;padding:10px 14px;border-radius:8px;border:none;font-weight:600;cursor:pointer;width:100%}
      .muted-link{color:var(--muted);font-size:13px;text-decoration:none}
      .error{color:#b91c1c;font-size:13px;margin-bottom:8px}
      .note{margin-top:12px;font-size:12px;color:var(--muted);text-align:center}
      @media (max-width:420px){.login-card{width:92vw;padding:18px}}
    </style>
  </head>
  <body>
    <div class="login-card">
      <div class="logo-wrap">
        <img src="/images/logo.png" alt="RECYGO" title="RECYGO" onerror="this.style.display='none'">
      </div>
      <h1>Crear cuenta</h1>
      <p class="lead">Crea tu cuenta para empezar a registrar evidencias y ganar puntos</p>

      @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div>
          <label for="name">Nombre</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" required>
        </div>

        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        </div>

        <div>
          <label for="password">Contraseña</label>
          <input id="password" name="password" type="password" required>
        </div>

        <div>
          <label for="password_confirmation">Confirmar contraseña</label>
          <input id="password_confirmation" name="password_confirmation" type="password" required>
        </div>

        <div style="margin-top:10px">
         <button type="submit">Crear cuenta</button>
        </div>
      </form>

      <div class="note">¿Ya tienes cuenta? <a class="muted-link" href="{{ route('login') }}">Inicia sesión</a></div>
  </div>
  </body>
</html>
