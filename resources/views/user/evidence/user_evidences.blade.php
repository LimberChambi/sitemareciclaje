@extends('layouts.user')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-semibold mb-4">Mis evidencias</h2>

        @if($evidences->isEmpty())
            <div class="text-gray-500">No has subido evidencias aún.</div>
        @else
            <ul class="space-y-3">
                @foreach($evidences as $e)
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
                                <div class="text-sm text-gray-500">{{ $e->cantidad_kg ?? '—' }} kg • {{ $e->created_at->format('d/m/Y H:i') }}</div>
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

            <div class="mt-4">
                {{ $evidences->links() }}
            </div>
        @endif
    </div>
@endsection
