@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Revisar Evidencia #{{ $evidence->id }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="font-semibold mb-2">Información del usuario</h3>
            <div><strong>Nombre:</strong> {{ $evidence->user->name ?? '-' }}</div>
            <div><strong>Email:</strong> {{ $evidence->user->email ?? '-' }}</div>
            <div><strong>Display:</strong> {{ $evidence->user->perfil->display_name ?? '-' }}</div>
            <div><strong>Puntos totales:</strong> {{ $evidence->user->puntos ?? 0 }}</div>
            <div class="mt-2"><a href="{{ route('admin.users.edit', $evidence->user->id) ?? '/admin/users' }}" class="text-blue-600">Ver perfil</a></div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="font-semibold mb-2">Detalles de la evidencia</h3>
            <div><strong>Reto / Meta:</strong> {{ $evidence->meta->descripcion ?? '-' }}</div>
            <div><strong>Tipo de basura:</strong> {{ $evidence->tipo_basura ?? '-' }}</div>
            <div><strong>Material:</strong> {{ $evidence->material ?? '-' }}</div>
            <div><strong>Cantidad:</strong> {{ $evidence->cantidad_kg ?? '-' }} {{ $evidence->cantidad_kg ? 'Kg' : '' }}</div>
            <div><strong>Comentario:</strong> {{ $evidence->comentario ?? '-' }}</div>
            <div><strong>Estado:</strong> {{ ucfirst($evidence->estado ?? 'pending') }}</div>
            <div><strong>Puntos asignados:</strong> {{ $evidence->puntos_asignados ?? '-' }}</div>
            <div><strong>Enviado:</strong> {{ $evidence->created_at ? \Carbon\Carbon::parse($evidence->created_at)->format('d/m/Y H:i') : '-' }}</div>
            <div><strong>Revisado por:</strong>
                @php $revisor = $evidence->reviewed_by ? \App\Models\User::find($evidence->reviewed_by) : null; @endphp
                {{ $revisor?->name ?? '-' }} - {{ $evidence->reviewed_at ? \Carbon\Carbon::parse($evidence->reviewed_at)->format('d/m/Y H:i') : '-' }}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="font-semibold mb-2">Archivo / Previsualización</h3>
            @if($evidence->archivo_path)
                @php
                    $url = asset('storage/' . $evidence->archivo_path);
                    $ext = pathinfo($evidence->archivo_path, PATHINFO_EXTENSION);
                @endphp

                @php $fileUrl = route('evidences.file', $evidence); @endphp
                @if(in_array(strtolower($ext), ['png','jpg','jpeg','gif','webp','svg']))
                    <img src="{{ $fileUrl }}" alt="evidence" style="max-width:100%;height:auto;border-radius:6px;" />
                @else
                    <p>Archivo: <a href="{{ $fileUrl }}" target="_blank" class="text-blue-600">Descargar / Ver</a></p>
                @endif

                <p class="mt-2"><a href="{{ $fileUrl }}" class="inline-block bg-gray-200 px-3 py-1 rounded">Descargar archivo</a></p>
            @else
                <p>No hay archivo adjunto.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <form action="{{ route('admin.evidences.approve', $evidence) }}" method="POST" style="display:inline;margin-right:8px;">
            @csrf
            <label class="block mb-1">Puntos a asignar</label>
            <input type="number" name="puntos" value="{{ $evidence->puntos_asignados ?? 1 }}" min="0" class="p-2 border rounded" />
            <button class="btn-green ml-2">Aprobar</button>
        </form>

        <form action="{{ route('admin.evidences.reject', $evidence) }}" method="POST" style="display:inline;margin-left:8px;">
            @csrf
            <label class="sr-only">Motivo</label>
            <input type="hidden" name="motivo" value="No cumple" />
            <button class="ml-2" style="background:#f87171;color:white;padding:0.4rem 0.8rem;border-radius:6px;border:none">Rechazar</button>
        </form>
    </div>
</div>
@endsection
