@extends('layouts.admin')

@section('content')
<style>
    .modal-bg {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }
    .modal-box {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.13);
        padding: 32px 28px 24px 28px;
        min-width: 340px;
        max-width: 400px;
        position: relative;
        animation: modalIn 0.2s;
    }
    @keyframes modalIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .modal-title {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 18px;
        text-align: center;
    }
    .modal-form label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .modal-form input, .modal-form select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        margin-bottom: 16px;
        font-size: 1rem;
        background: #f9fafb;
        transition: border 0.2s;
    }
    .modal-form input:focus, .modal-form select:focus {
        border-color: #2563eb;
        outline: none;
    }
    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 8px;
    }
    .btn-save {
        background: #2563eb;
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        padding: 8px 22px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-save:hover { background: #1d4ed8; }
    .btn-cancel {
        background: #e5e7eb;
        color: #374151;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        padding: 8px 22px;
        cursor: pointer;
        transition: background 0.2s;
        text-decoration: none;
    }
    .btn-cancel:hover { background: #d1d5db; }
</style>
<div class="modal-bg">
    <div class="modal-box">
        <div class="modal-title">Editar Usuario</div>
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')
            <label>Nombre</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" required>
            <label>Contraseña (dejar vacío para no cambiar)</label>
            <input type="password" name="password">
            <label>Rol</label>
            <select name="role">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" @if($user->roles->contains('name', $role->name)) selected @endif>{{ $role->name }}</option>
                @endforeach
            </select>
            <div class="modal-actions">
                <button type="submit" class="btn-save">Actualizar</button>
                <a href="{{ route('admin.users.index') }}" class="btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
