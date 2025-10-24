@extends('layouts.user')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold">Subir Evidencia</h2>
        <a href="{{ route('home') }}" class="text-sm px-3 py-2 bg-gray-100 rounded hover:bg-gray-200">← Volver al dashboard</a>
    </div>
    <form action="{{ route('evidences.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-4">
        @csrf
        <div class="mb-4">
            <label>Tipo de basura</label>
            <select name="tipo_basura" class="p-2 border rounded w-full">
                <option value="papel">Papel</option>
                <option value="metal">Metal</option>
                <option value="vidrio">Vidrio</option>
                <option value="plastico">Plástico</option>
                <option value="organico">Orgánico</option>
                <option value="otro">Otro</option>
            </select>
        </div>

        <div class="mb-4">
            <label>Cantidad (kg)</label>
            <input type="number" step="0.01" name="cantidad_kg" class="p-2 border rounded w-full" />
        </div>
        <div class="mb-4">
            <label>Comentario</label>
            <textarea name="comentario" class="p-2 border rounded w-full"></textarea>
        </div>
        <div class="mb-4">
            <label>Archivo (foto)</label>
            <input type="file" name="archivo" accept="image/*" />
        </div>
        <button class="btn-green">Subir evidencia</button>
    </form>
</div>
@endsection
