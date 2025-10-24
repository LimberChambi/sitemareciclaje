<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Basurero;
use Illuminate\Support\Facades\Auth;

class BasureroController extends Controller
{
    public function create()
    {
        return view('user.basureros.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'nombre' => 'required|string|max:191',
            'direccion' => 'required|string|max:255',
            'codigo' => 'required|string|max:100|unique:basureros,codigo',
            'tipo' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        $data['user_id'] = $user->id;

        $basurero = Basurero::create($data);

        return redirect()->route('user.basureros')->with('success', 'Basurero registrado correctamente.');
    }
}
