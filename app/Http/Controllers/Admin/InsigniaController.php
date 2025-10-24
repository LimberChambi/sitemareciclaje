<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Insignia;

class InsigniaController extends Controller
{
    public function index()
    {
        $insignias = Insignia::all();
        return view('admin.insignias.index', compact('insignias'));
    }

    public function create()
    {
        return view('admin.insignias.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'icono' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg,webp|max:4096',
        ]);

        // Preparar datos base
        $payload = [
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
        ];

        // Subir archivo si viene
        if ($request->hasFile('icono')) {
            $path = $request->file('icono')->store('insignias', 'public'); // ej: insignias/uuid.png
            // Guardamos ruta relativa; la vista la resolverá con asset('storage/...')
            $payload['icono_path'] = $path; // NO prefijamos 'storage/' aquí
        }

        Insignia::create($payload);
        return redirect()->route('admin.insignias.index')->with('success', 'Insignia creada correctamente.');
    }

    public function edit(Insignia $insignia)
    {
        return view('admin.insignias.edit', compact('insignia'));
    }

    public function update(Request $request, Insignia $insignia)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'icono' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg,webp|max:4096',
        ]);

        $payload = [
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
        ];

        if ($request->hasFile('icono')) {
            $path = $request->file('icono')->store('insignias', 'public');
            $payload['icono_path'] = $path;
        }

        $insignia->update($payload);
        return redirect()->route('admin.insignias.index')->with('success', 'Insignia actualizada correctamente.');
    }

    public function destroy(Insignia $insignia)
    {
        $insignia->delete();
        return redirect()->route('admin.insignias.index')->with('success', 'Insignia eliminada correctamente.');
    }
}
