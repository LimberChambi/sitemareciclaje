@extends('layouts.user')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded shadow">
            <h2 class="text-2xl font-semibold mb-4">Hola, {{ auth()->user()->name }}</h2>

            <div class="mb-6">
                <p class="text-gray-600">Puntos acumulados</p>
                <div class="text-3xl font-bold">{{ $userPuntos }}</div>
            </div>

            <div class="mb-4 flex items-center space-x-3">
                <a href="{{ route('evidences.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded shadow">Subir evidencia</a>
                <a href="{{ route('evidences.mine') }}" class="px-4 py-2 border rounded">Ver todas mis evidencias</a>
            </div>

            <h3 class="text-xl font-medium mb-2">Evidencias recientes</h3>
            @if($recentEvidences->isEmpty())
                <div class="text-gray-500">Aún no has subido evidencias. Empieza subiendo una.</div>
            @else
                <ul class="space-y-3">
                    @foreach($recentEvidences as $e)
                            <li class="p-3 border rounded flex justify-between items-center">
                                <div class="flex items-center space-x-3">
                                    @if($e->archivo_path)
                                        @php $ext = strtolower(pathinfo($e->archivo_path, PATHINFO_EXTENSION)); @endphp
                                        @if(in_array($ext, ['png','jpg','jpeg','gif','webp','svg']))
                                            <a href="{{ route('evidences.file', $e) }}" target="_blank"><img src="{{ route('evidences.file', $e) }}" alt="thumb" class="w-16 h-12 object-cover rounded" /></a>
                                        @endif
                                    @endif
                                    <div>
                                        <div class="font-semibold">{{ ucfirst($e->tipo_basura ?? 'Evidencia') }} - {{ $e->material ?? '' }}</div>
                                        <div class="text-sm text-gray-500">{{ $e->cantidad_kg ?? '—' }} kg • {{ $e->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="text-sm">
                                    @if($e->archivo_path)
                                            <a href="{{ route('evidences.file', $e) }}" target="_blank" class="text-blue-600">Ver / Descargar</a>
                                    @endif
                                    <div class="mt-2">
                                    @if($e->estado === 'approved' || $e->estado === 'aprobada')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded">Aprobada</span>
                                    @elseif($e->estado === 'rejected' || $e->estado === 'rechazada')
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded">Rechazada</span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded">Pendiente</span>
                                    @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                </ul>
            @endif
    </div>

        <aside class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold mb-3">Recompensas disponibles</h3>
            @if($recompensas->isEmpty())
                <div class="text-gray-500 mb-4">No hay recompensas ahora mismo.</div>
            @else
                <ul class="space-y-3 mb-4">
                    @foreach($recompensas as $r)
                        <li class="border p-2 rounded flex justify-between items-center">
                            <div>
                                <div class="font-medium">{{ $r->titulo ?? 'Recompensa' }}</div>
                                <div class="text-sm text-gray-500">{{ $r->descripcion ?? '' }}</div>
                            </div>
                            <div class="text-sm text-right">
                                <div class="mb-2">{{ $r->costo_puntos ?? 0 }} pts</div>
                                <form method="POST" action="{{ route('user.recompensas.redeem', $r->id) }}">
                                    @csrf
                                    @php
                                        $canRedeem = ($userPuntos ?? 0) >= ($r->costo_puntos ?? 0);
                                    @endphp
                                        <button type="submit" class="px-3 py-1 rounded text-white " style="background: {{ $canRedeem ? '#059669' : '#6b7280' }}" @if(! $canRedeem) disabled @endif>
                                        @if($canRedeem) Canjear @else No suficiente pts @endif
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <h3 class="text-lg font-semibold mb-3">Mis insignias</h3>
            @if($insignias->isEmpty())
                <div class="text-gray-500">Aún no tienes insignias.</div>
            @else
                <div class="space-y-2">
                    @foreach($insignias as $i)
                        @php
                            // Resolver URL del icono desde distintos campos o usar un fallback
                            $iconUrl = null;
                            // 1) Si viene un campo 'icono' y parece URL absoluta, úsalo
                            if (!empty($i->icono) && filter_var($i->icono, FILTER_VALIDATE_URL)) {
                                $iconUrl = $i->icono;
                            }
                            // 2) Si viene 'icono_path' (ruta relativa), construir con asset()
                            elseif (!empty($i->icono_path)) {
                                $p = ltrim($i->icono_path, '/');
                                if (preg_match('/^https?:\/\//i', $p)) {
                                    $iconUrl = $p;
                                } else {
                                    // Si no empieza por images|build|storage, asumir que está en storage/
                                    if (!preg_match('/^(images|build|storage)\//i', $p)) {
                                        $p = 'storage/'.$p;
                                    }
                                    $iconUrl = asset($p);
                                }
                            }
                            // 3) Si no existe nada, usar un logo pequeño como ejemplo (fallback)
                            if (!$iconUrl) {
                                $iconUrl = asset('images/logo-32.png');
                            }
                        @endphp
                        <div class="flex items-center space-x-3">
                            <img src="{{ $iconUrl }}" alt="{{ $i->nombre }}" class="w-8 h-8 rounded" />
                            <div class="text-sm">{{ $i->nombre }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </aside>
    </div>

@endsection
