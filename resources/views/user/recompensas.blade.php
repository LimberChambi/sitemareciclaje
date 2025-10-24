@extends('layouts.user')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-semibold mb-4">Recompensas</h2>
        <form method="GET" action="{{ route('user.recompensas') }}" class="mb-4 flex items-center space-x-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar recompensa" class="border rounded p-2">
            <input type="number" name="min" value="{{ request('min') }}" placeholder="Min pts" class="border rounded p-2 w-24">
            <input type="number" name="max" value="{{ request('max') }}" placeholder="Max pts" class="border rounded p-2 w-24">
            <button class="px-3 py-2 bg-blue-600 text-white rounded">Filtrar</button>
        </form>

        @if(isset($recompensas) && $recompensas->count())
            <ul class="space-y-3">
                @foreach($recompensas as $r)
                    <li class="p-3 border rounded flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            @php
                                $iconUrl = null;
                                if (!empty($r->icono) && filter_var($r->icono, FILTER_VALIDATE_URL)) {
                                    $iconUrl = $r->icono;
                                }
                                if (!$iconUrl) { $iconUrl = asset('images/logo-32.png'); }
                            @endphp
                            <img src="{{ $iconUrl }}" alt="{{ $r->titulo }}" class="w-8 h-8 rounded" />
                            <div>
                                <div class="font-medium">{{ $r->titulo }}</div>
                                <div class="text-sm text-gray-500">{{ $r->descripcion }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="mb-2">{{ $r->costo_puntos }} pts</div>
                            @if(in_array($r->id, $canjeadas ?? []))
                                <div class="text-sm text-green-600 font-semibold">Canjeada</div>
                            @else
                                <form method="POST" action="{{ route('recompensas.redeem', $r->id) }}">
                                    @csrf
                                    <button class="px-3 py-1 bg-green-600 text-white rounded">Canjear</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4">{{ $recompensas->links() }}</div>
        @else
            <div class="text-gray-500">No hay recompensas disponibles.</div>
        @endif
    </div>
@endsection
