<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evidence;
use App\Models\Recompensa;
use App\Models\Insignia;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Puntos: preferir campo users.puntos, fallback a tabla perfiles
        $userPuntos = $user->puntos ?? null;
        if (is_null($userPuntos)) {
            $perfil = \DB::table('perfiles')->where('usuario_id', $user->id)->first();
            $userPuntos = $perfil?->puntos ?? 0;
        }

        $recentEvidences = Evidence::where('user_id', $user->id)->orderBy('created_at', 'desc')->take(5)->get();
    $recompensas = Recompensa::orderBy('costo_puntos')->take(5)->get();
    // Obtener insignias del usuario usando la relación definida (insignias -> usuarios)
    $insignias = Insignia::whereHas('usuarios', function($q) use ($user) { $q->where('usuario_id', $user->id); })->get();

        return view('home', compact('userPuntos','recentEvidences','recompensas','insignias'));
    }

    public function userEvidences(Request $request)
    {
        $user = $request->user();
        $evidences = Evidence::where('user_id', $user->id)->orderBy('created_at','desc')->paginate(15);
        return view('evidence.user_evidences', compact('evidences'));
    }

    public function redeem(Request $request, \App\Models\Recompensa $recompensa)
    {
        $user = $request->user();

        // Obtener puntos actuales
        $userPuntos = $user->puntos ?? null;
        if (is_null($userPuntos)) {
            $perfil = \DB::table('perfiles')->where('usuario_id', $user->id)->first();
            $userPuntos = $perfil?->puntos ?? 0;
        }

        if (($userPuntos ?? 0) < ($recompensa->costo_puntos ?? 0)) {
            return back()->with('error', 'No tienes puntos suficientes para canjear esta recompensa.');
        }

        // Restar puntos al usuario: preferir campo users.puntos, si no existe actualizar perfiles
        if (isset($user->puntos)) {
            $user->puntos = $user->puntos - $recompensa->costo_puntos;
            $user->save();
        } else {
            \DB::table('perfiles')->where('usuario_id', $user->id)->decrement('puntos', $recompensa->costo_puntos);
        }

        // Registrar canje
        \App\Models\UsuarioRecompensa::create([
            'usuario_id' => $user->id,
            'recompensa_id' => $recompensa->id,
            'canjeado_en' => now(),
        ]);

        return back()->with('success', 'Recompensa canjeada correctamente.');
    }
}
