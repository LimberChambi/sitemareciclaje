@extends('layouts.user')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-semibold mb-4">Mis insignias</h2>
        @if(isset($insignias) && $insignias->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($insignias as $iu)
                    <div class="p-3 border rounded flex items-center space-x-3">
                        @php
                            $iconUrl = null;
                            if ($iu->insignia) {
                                // 'icono' como URL absoluta
                                if (!empty($iu->insignia->icono) && filter_var($iu->insignia->icono, FILTER_VALIDATE_URL)) {
                                    $iconUrl = $iu->insignia->icono;
                                } elseif (!empty($iu->insignia->icono_path)) {
                                    // ruta relativa o absoluta
                                    $p = ltrim($iu->insignia->icono_path, '/');
                                    if (preg_match('/^https?:\/\//i', $p)) {
                                        $iconUrl = $p;
                                    } else {
                                        if (!preg_match('/^(images|build|storage)\//i', $p)) {
                                            $p = 'storage/'.$p;
                                        }
                                        $iconUrl = asset($p);
                                    }
                                }
                            }
                            if (!$iconUrl) {
                                $iconUrl = asset('images/logo-32.png');
                            }
                        @endphp
                        <img src="{{ $iconUrl }}" class="w-12 h-12 rounded" alt="icono insignia" />
                        <div>
                            <div class="font-semibold">{{ $iu->insignia?->nombre ?? 'Insignia' }}</div>
                            <div class="text-sm text-gray-500">Otorgada: {{ $iu->otorgado_en ? \Carbon\Carbon::parse($iu->otorgado_en)->format('d/m/Y') : '—' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-gray-500">Aún no tienes insignias.</div>
        @endif
    </div>
@endsection
