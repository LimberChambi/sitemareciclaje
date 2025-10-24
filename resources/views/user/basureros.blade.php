@extends('layouts.user')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-semibold mb-4">Mis basureros</h2>
        <div class="flex justify-between items-center mb-4">
            <form method="GET" action="{{ route('user.basureros') }}" class="flex items-center space-x-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar nombre o dirección" class="border rounded p-2">
                <select name="tipo" class="border rounded p-2">
                    <option value="">Todos los tipos</option>
                    <option value="pequeño" {{ request('tipo')=='pequeño' ? 'selected' : '' }}>Pequeño</option>
                    <option value="grande" {{ request('tipo')=='grande' ? 'selected' : '' }}>Grande</option>
                </select>
                <button class="px-3 py-2 bg-blue-600 text-white rounded">Filtrar</button>
            </form>

            <a href="{{ route('user.basureros.create') }}" class="px-4 py-2 bg-green-600 text-white rounded">Registrar basurero</a>
        </div>

        @if(isset($basureros) && $basureros->count())
            <ul class="space-y-3">
                @foreach($basureros as $b)
                    <li class="p-3 border rounded flex justify-between items-start">
                        <div>
                            <div class="font-semibold">{{ $b->nombre }} <span class="text-xs text-gray-500">(Código: {{ $b->codigo ?? '—' }})</span></div>
                            <div class="text-sm text-gray-500">{{ $b->descripcion }}</div>
                            <div class="text-xs text-gray-400">{{ $b->direccion }}</div>
                        </div>
                        <div class="text-sm text-gray-600">Tipo: {{ $b->tipo ?? '—' }}</div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4">{{ $basureros->links() }}</div>
        @else
            <div class="text-gray-500">No tienes basureros asignados.</div>
        @endif
    </div>
@endsection
