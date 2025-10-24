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
    .user-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1rem;
    }
    .user-table th, .user-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }
    .user-table th {
        background: #f3f4f6;
        font-weight: bold;
    }
    .user-table tr:last-child td {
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
    .badge { background: #e0e7ff; color: #3730a3; border-radius: 4px; padding: 2px 8px; font-size: 0.9em; margin-right: 2px; }
    .protected { background: #fee2e2; color: #b91c1c; border-radius: 4px; padding: 2px 8px; font-size: 0.9em; }
    .create-link { display: inline-block; margin-bottom: 12px; background: #22c55e; color: #fff; padding: 8px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; transition: background 0.2s; }
    .create-link:hover { background: #16a34a; }
</style>
<h1 style="font-size:2rem;font-weight:bold;margin-bottom:18px;">Gestión de usuarios</h1>
<a href="{{ route('admin.users.create') }}" class="create-link">Crear nuevo usuario</a>
<div class="table-box">
    <table class="user-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Roles</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>@foreach($user->roles as $r)<span class="badge">{{ $r->name }}</span>@endforeach</td>
                <td>
                    @php
                        $protectedEmail = 'limberchambiquisp2255@gmail.com';
                        $isProtected = strtolower($user->email) === strtolower($protectedEmail);
                    @endphp
                    @if($isProtected)
                        <span class="protected">Protegido</span>
                    @else
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-edit">Editar</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Borrar</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div style="margin-top:18px;">{{ $users->links() }}</div>
@endsection

