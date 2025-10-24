@extends('layouts.user')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-semibold mb-4">Retos</h2>
        <form method="GET" action="{{ route('user.retos') }}" class="mb-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar reto" class="border rounded p-2 w-64">
            <button class="px-3 py-2 bg-blue-600 text-white rounded">Buscar</button>
        </form>

        @if(isset($retos) && $retos->count())
            <ul class="space-y-3">
                @foreach($retos as $reto)
                    <li class="p-3 border rounded">
                        <div class="font-semibold">{{ $reto->titulo }}</div>
                        <div class="text-sm text-gray-600">{{ $reto->descripcion }}</div>
                        <div class="text-sm text-gray-500 mt-2">Recompensa: {{ $reto->puntos_recompensa ?? 0 }} pts</div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4">{{ $retos->links() }}</div>
        @else
            <div class="text-gray-500">No hay retos disponibles ahora mismo.</div>
        @endif
    </div>
@endsection
