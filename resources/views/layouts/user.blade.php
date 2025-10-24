<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BasureroInt - Usuario</title>
            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="font-bold" style="display:flex;align-items:center;gap:12px">
                <div style="width:44px;height:44px;border-radius:50%;overflow:hidden;background:#fff;display:flex;align-items:center;justify-content:center">
                    <img src="/images/logo.png" alt="RECYGO" title="RECYGO" style="width:40px;height:40px;object-fit:cover;display:block" onerror="this.style.display='none'">
                </div>
                <span>RECYGO</span>
            </a>
            <div class="flex items-center space-x-4">
                @auth
                    <div class="text-sm">Bienvenido, {{ auth()->user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button class="px-3 py-1 bg-red-600 text-white rounded">Salir</button>
                    </form>
                @else
                    <a href="/login" class="mr-2">Iniciar sesión</a>
                    <a href="/register">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4">
        <div class="flex">
            <div id="sidebar-wrapper" class="hidden md:block">
                @include('user.partials.sidebar')
            </div>

            <div class="flex-1">
                <div class="mb-4 md:hidden">
                    <button id="toggle-sidebar" class="px-3 py-2 bg-blue-600 text-white rounded">Menú</button>
                </div>
                @yield('content')
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const btn = document.getElementById('toggle-sidebar');
            const sidebar = document.getElementById('sidebar-wrapper');
            if(btn && sidebar){
                btn.addEventListener('click', ()=>{ sidebar.classList.toggle('hidden'); });
            }
        });
    </script>
</body>
</html>
