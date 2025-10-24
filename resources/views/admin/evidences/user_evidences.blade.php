@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Evidencias de {{ $user->name }}</h2>
    <div class="bg-white rounded-lg shadow p-4">
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Material</th><th>Cantidad (Kg)</th><th>Tipo</th><th>Fecha</th><th>Archivo</th><th>Estado</th></tr>
            </thead>
            <tbody>
                @foreach($evidences as $e)
                <tr>
                    <td>{{ $e->id }}</td>
                    <td>{{ $e->material ?? '-' }}</td>
                    <td>{{ $e->cantidad_kg ?? '-' }}</td>
                    <td>{{ $e->tipo_basura ?? '-' }}</td>
                    <td>{{ $e->created_at->format('Y-m-d H:i') }}</td>
                    <td><a href="{{ asset('storage/' . $e->archivo_path) }}" target="_blank">Ver</a></td>
                    <td>{{ ucfirst($e->estado) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
