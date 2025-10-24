@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Basureros registrados</h2>
    <div class="bg-white rounded-lg shadow p-4">
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Registrado por</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                @foreach($basureros as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td>{{ $b->nombre }}</td>
                    <td>{{ $b->user->name ?? '-' }}</td>
                    <td>{{ $b->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
