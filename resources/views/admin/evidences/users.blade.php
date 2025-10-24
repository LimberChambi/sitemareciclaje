@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Usuarios con evidencias</h2>
    <div class="bg-white rounded-lg shadow p-4">
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Evidencias</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->evidences_count }}</td>
                    <td><a href="{{ route('admin.evidences.user', $u) }}">Ver evidencias</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
