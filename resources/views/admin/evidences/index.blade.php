@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Evidencias</h2>
    @if(session('success'))<div class="mb-4 text-green-600">{{ session('success') }}</div>@endif
    <div class="bg-white rounded-lg shadow p-4">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Meta</th>
                    <th>Tipo</th>
                    <th>Archivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evidences as $e)
                <tr>
                    <td>{{ $e->id }}</td>
                    <td>{{ $e->user->name }}</td>
                    <td>{{ $e->meta->descripcion ?? '-' }}</td>
                    <td>{{ $e->tipo_basura ?? '-' }}</td>
                    <td>
                        @if($e->archivo_path)
                            @php $ext = strtolower(pathinfo($e->archivo_path, PATHINFO_EXTENSION)); @endphp
                            @if(in_array($ext, ['png','jpg','jpeg','gif','webp','svg']))
                                <a href="{{ route('evidences.file', $e) }}" target="_blank"><img src="{{ route('evidences.file', $e) }}" alt="thumb" style="width:56px;height:40px;object-fit:cover;border-radius:4px"/></a>
                            @else
                                <a href="{{ route('evidences.file', $e) }}" target="_blank">Ver</a>
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ ucfirst($e->estado) }}</td>
                    <td><a href="{{ route('admin.evidences.show', $e) }}">Revisar</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $evidences->links() }}</div>
    </div>
</div>
@endsection
