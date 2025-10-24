<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evidence;
use App\Models\User;
use App\Models\TransaccionPunto;
use App\Models\Perfil;

class EvidenceController extends Controller
{
    public function index()
    {
        $evidences = Evidence::with('user','meta')->orderBy('created_at','desc')->paginate(20);
        return view('admin.evidences.index', compact('evidences'));
    }

    // Lista de usuarios con evidencias (para el sidebar)
    public function users()
    {
        $users = User::withCount('evidences')->get();
        return view('admin.evidences.users', compact('users'));
    }

    // Muestra evidencias de un usuario específico
    public function userEvidences(User $user)
    {
        $evidences = $user->evidences()->with('meta')->orderBy('created_at','desc')->get();
        return view('admin.evidences.user_evidences', compact('user','evidences'));
    }

    public function show($evidenceId)
    {
        $evidence = Evidence::with('user','meta')->find($evidenceId);
        if (! $evidence) {
            return redirect()->route('admin.evidences.index')->with('error', 'Evidencia no encontrada.');
        }
        return view('admin.evidences.show', compact('evidence'));
    }

    public function approve(Request $request, Evidence $evidence)
    {
        $request->validate([ 'puntos' => 'nullable|integer|min:0' ]);
        $evidence->estado = 'approved';
        $evidence->puntos_asignados = $request->input('puntos', 1);
        $evidence->reviewed_by = auth()->id();
        $evidence->reviewed_at = now();
        $evidence->save();

        // Registrar transacción y actualizar puntos en el perfil del usuario
        $usuario = $evidence->user;
        $puntos = (int) $evidence->puntos_asignados;

        // Crear transacción de puntos
        TransaccionPunto::create([
            'usuario_id' => $usuario->id,
            'puntos' => $puntos,
            'motivo' => 'Aprobación de evidencia',
            'meta' => json_encode(['evidence_id' => $evidence->id, 'tipo' => $evidence->tipo_basura ?? null]),
            'ocurrio_en' => now(),
        ]);

        // Sumar puntos directamente en el usuario (campo users.puntos)
        $usuario->puntos = ($usuario->puntos ?? 0) + $puntos;
        $usuario->save();

        return redirect()->route('admin.evidences.index')->with('success','Evidencia aprobada.');
    }

    public function reject(Request $request, Evidence $evidence)
    {
        $request->validate([ 'motivo' => 'nullable|string' ]);
        $evidence->estado = 'rejected';
        $evidence->reviewed_by = auth()->id();
        $evidence->reviewed_at = now();
        $evidence->save();

        return redirect()->route('admin.evidences.index')->with('success','Evidencia rechazada.');
    }
}
