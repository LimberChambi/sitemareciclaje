@extends('layouts.user')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Registrar nuevo basurero</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('user.basureros.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-4">
            <label class="block">
                <span class="text-gray-700">Nombre</span>
                <input type="text" name="nombre" value="{{ old('nombre') }}" class="mt-1 block w-full border rounded p-2" required>
                @error('nombre') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </label>

            <label class="block">
                <span class="text-gray-700">Dirección</span>
                <input type="text" name="direccion" value="{{ old('direccion') }}" class="mt-1 block w-full border rounded p-2" required>
                @error('direccion') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </label>

            <label class="block">
                <span class="text-gray-700">Código / ID</span>
                <input type="text" name="codigo" value="{{ old('codigo') }}" class="mt-1 block w-full border rounded p-2" required>
                @error('codigo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </label>

            <label class="block">
                <span class="text-gray-700">Tipo</span>
                <input type="text" name="tipo" value="{{ old('tipo') }}" class="mt-1 block w-full border rounded p-2">
                @error('tipo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </label>

            <label class="block">
                <span class="text-gray-700">Descripción</span>
                <textarea name="descripcion" rows="4" class="mt-1 block w-full border rounded p-2">{{ old('descripcion') }}</textarea>
                @error('descripcion') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </label>

            <div class="flex justify-end">
                <a href="{{ route('user.basureros') }}" class="mr-2 inline-block px-4 py-2 bg-gray-200 rounded">Cancelar</a>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Registrar</button>
            </div>
        </div>
    </form>
</div>
@endsection
