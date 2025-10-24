<aside class="w-64 bg-white p-4 rounded shadow mr-6">
    <nav class="space-y-2">
        @php $r = request(); @endphp
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded {{ $r->routeIs('home') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">Inicio</a>
        <a href="{{ route('user.retos') }}" class="block px-3 py-2 rounded {{ $r->routeIs('user.retos') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">Retos</a>
        <a href="{{ route('user.insignias') }}" class="block px-3 py-2 rounded {{ $r->routeIs('user.insignias') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">Mis insignias</a>
        <a href="{{ route('user.recompensas') }}" class="block px-3 py-2 rounded {{ $r->routeIs('user.recompensas') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">Recompensas</a>
        <a href="{{ route('user.basureros') }}" class="block px-3 py-2 rounded {{ $r->routeIs('user.basureros') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">Mis basureros</a>
    </nav>
</aside>