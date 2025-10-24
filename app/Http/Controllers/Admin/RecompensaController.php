<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recompensa;

class RecompensaController extends Controller
{
    public function index()
    {
        $recompensas = Recompensa::all();
        return view('admin.recompensas.index', compact('recompensas'));
    }

    public function create()
    {
        return view('admin.recompensas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'puntos' => 'required|integer|min:0',
            'icono' => 'nullable|string|max:255',
        ]);
        Recompensa::create($data);
        return redirect()->route('admin.recompensas.index')->with('success', 'Recompensa creada correctamente.');
    }

    public function edit(Recompensa $recompensa)
    {
        return view('admin.recompensas.edit', compact('recompensa'));
    }

    public function update(Request $request, Recompensa $recompensa)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'puntos' => 'required|integer|min:0',
            'icono' => 'nullable|string|max:255',
        ]);
        $recompensa->update($data);
        return redirect()->route('admin.recompensas.index')->with('success', 'Recompensa actualizada correctamente.');
    }

    public function destroy(Recompensa $recompensa)
    {
        $recompensa->delete();
        return redirect()->route('admin.recompensas.index')->with('success', 'Recompensa eliminada correctamente.');
    }
}
