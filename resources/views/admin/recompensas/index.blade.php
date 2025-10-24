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
    .reward-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1rem;
    }
    .reward-table th, .reward-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }
    .reward-table th {
        background: #f3f4f6;
        font-weight: bold;
    }
    .reward-table tr:last-child td {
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
<h1 style="font-size:2rem;font-weight:bold;margin-bottom:18px;">Recompensas</h1>
<a href="{{ route('admin.recompensas.create') }}" class="create-link">Crear nueva recompensa</a>
<div class="table-box">
    <table class="reward-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Puntos</th>
                <th>Icono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recompensas as $recompensa)
            <tr>
                <td>{{ $recompensa->id }}</td>
                <td>{{ $recompensa->nombre }}</td>
                <td>{{ $recompensa->puntos }}</td>
                <td><img src="{{ $recompensa->icono ?? 'https://cdn-icons-png.flaticon.com/512/1828/1828884.png' }}" alt="icono" style="width:28px;height:28px;border-radius:50%;border:1px solid #e5e7eb;" /></td>
                <td>
                    <a href="{{ route('admin.recompensas.edit', $recompensa) }}" class="btn btn-edit">Editar</a>
                    <form action="{{ route('admin.recompensas.destroy', $recompensa) }}" method="POST" style="display:inline;">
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
