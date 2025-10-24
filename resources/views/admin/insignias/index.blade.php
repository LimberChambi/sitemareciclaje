@extends('layouts.admin')

@section('content')
<style>
    .table-box {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        padding: 24px;
        margin-top: 16px;
    }
    .badge-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1rem;
    }
    .badge-table th, .badge-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }
    .badge-table th {
        background: #f3f4f6;
        font-weight: bold;
    }
    .badge-table tr:last-child td {
        border-bottom: none;
    }
    .btn {
        padding: 6px 16px;
        border-radius: 6px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        margin-right: 4px;
        transition: background 0.2s;
    }
    .btn-edit { background: #2563eb; color: #fff; }
    .btn-edit:hover { background: #1d4ed8; }
    .btn-delete { background: #ef4444; color: #fff; }
    .btn-delete:hover { background: #b91c1c; }
    .create-link { display: inline-block; margin-bottom: 12px; background: #22c55e; color: #fff; padding: 8px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; transition: background 0.2s; }
    .create-link:hover { background: #16a34a; }
</style>
<h1 style="font-size:2rem;font-weight:bold;margin-bottom:18px;">Insignias</h1>
<a href="{{ route('admin.insignias.create') }}" class="create-link">Crear nueva insignia</a>
<div class="table-box">
    <table class="badge-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Icono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($insignias as $insignia)
            <tr>
                <td>{{ $insignia->id }}</td>
                <td>{{ $insignia->nombre }}</td>
                <td>{{ $insignia->descripcion }}</td>
                <td>
                    @php
                        $iconUrl = null;
                        if (!empty($insignia->icono) && filter_var($insignia->icono, FILTER_VALIDATE_URL)) {
                            $iconUrl = $insignia->icono;
                        } elseif (!empty($insignia->icono_path)) {
                            $p = ltrim($insignia->icono_path, '/');
                            if (preg_match('/^https?:\/\//i', $p)) { $iconUrl = $p; }
                            else { $iconUrl = asset('storage/'.preg_replace('/^storage\//','', $p)); }
                        }
                        if (!$iconUrl) { $iconUrl = 'https://cdn-icons-png.flaticon.com/512/1828/1828884.png'; }
                    @endphp
                    <img src="{{ $iconUrl }}" alt="icono" style="width:28px;height:28px;border-radius:50%;border:1px solid #e5e7eb;" />
                </td>
                <td>
                    <a href="{{ route('admin.insignias.edit', $insignia) }}" class="btn btn-edit">Editar</a>
                    <form action="{{ route('admin.insignias.destroy', $insignia) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
