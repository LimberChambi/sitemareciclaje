@extends('layouts.admin')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Metas</h1>
    <a href="#" class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Crear nueva meta</a>
    <table class="min-w-full bg-white rounded shadow">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">ID</th>
                <th class="py-2 px-4 border-b">Descripción</th>
                <th class="py-2 px-4 border-b">Progreso</th>
                <th class="py-2 px-4 border-b">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($metas as $meta)
            <tr>
                <td class="py-2 px-4 border-b">{{ $meta->id }}</td>
                <td class="py-2 px-4 border-b">{{ $meta->descripcion }}</td>
                <td class="py-2 px-4 border-b">{{ $meta->progreso }}%</td>
                <td class="py-2 px-4 border-b">
                    <a href="#" class="text-blue-600 hover:underline">Editar</a>
                    <form action="#" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline ml-2">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
