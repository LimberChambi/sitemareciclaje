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
    .modal-form input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        margin-bottom: 16px;
        font-size: 1rem;
        background: #f9fafb;
        transition: border 0.2s;
    }
    .modal-form input:focus {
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
        background: #22c55e;
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        padding: 8px 22px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-save:hover { background: #16a34a; }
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
        <div class="modal-title">Editar Insignia</div>
    <form action="{{ route('admin.insignias.update', $insignia) }}" method="POST" class="modal-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label>Nombre</label>
            <input type="text" name="nombre" value="{{ $insignia->nombre }}" required>
            <label>Descripción</label>
            <input type="text" name="descripcion" value="{{ $insignia->descripcion }}" required>
            <label>Icono (archivo)</label>
            <input type="file" name="icono" accept="image/*">
            @php
                $prev = null;
                if (!empty($insignia->icono) && filter_var($insignia->icono, FILTER_VALIDATE_URL)) {
                    $prev = $insignia->icono;
                } elseif (!empty($insignia->icono_path)) {
                    $p = ltrim($insignia->icono_path, '/');
                    if (preg_match('/^https?:\/\//i', $p)) { $prev = $p; }
                    else { $prev = asset('storage/'.preg_replace('/^storage\//','', $p)); }
                }
            @endphp
            @if($prev)
                <div style="margin-top:4px;margin-bottom:10px;">
                    <img src="{{ $prev }}" alt="icono actual" style="width:36px;height:36px;border-radius:6px;border:1px solid #e5e7eb;" />
                    <small style="color:#6b7280;">Icono actual</small>
                </div>
            @endif
            <small style="display:block;color:#6b7280;margin-top:-6px;margin-bottom:10px;">Sube una nueva imagen para reemplazar el icono actual. Máx 4MB.</small>
            <div class="modal-actions">
                <button type="submit" class="btn-save">Actualizar</button>
                <a href="{{ route('admin.insignias.index') }}" class="btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
