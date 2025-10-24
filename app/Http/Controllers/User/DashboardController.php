<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evidence;
use App\Models\Recompensa;
use App\Models\Insignia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $userPuntos = $user->puntos ?? null;
        if (is_null($userPuntos)) {
            $perfil = \DB::table('perfiles')->where('usuario_id', $user->id)->first();
            $userPuntos = $perfil?->puntos ?? 0;
        }

        $recentEvidences = Evidence::where('user_id', $user->id)->orderBy('created_at', 'desc')->take(5)->get();
        $recompensas = Recompensa::orderBy('costo_puntos')->take(5)->get();
        $insignias = Insignia::whereHas('usuarios', function($q) use ($user) { $q->where('usuario_id', $user->id); })->get();

        return view('user.dashboard', compact('userPuntos','recentEvidences','recompensas','insignias'));
    }

    public function userEvidences(Request $request)
    {
        $user = $request->user();
        $evidences = Evidence::where('user_id', $user->id)->orderBy('created_at','desc')->paginate(15);
        return view('user.evidence.user_evidences', compact('evidences'));
    }

    public function retos(Request $request)
    {
        $now = now();
        $q = $request->query('q');

        $query = \App\Models\Reto::where(function($qq) use ($now){
            $qq->whereNull('inicia_en')->orWhere('inicia_en', '<=', $now);
        })->where(function($qq) use ($now){
            $qq->whereNull('termina_en')->orWhere('termina_en', '>=', $now);
        });

        if ($q) {
            $query->where('titulo', 'like', "%{$q}%")->orWhere('descripcion', 'like', "%{$q}%");
        }

        $retos = $query->orderBy('created_at','desc')->paginate(8)->withQueryString();
        return view('user.retos', compact('retos'));
    }

    public function insigniasPage(Request $request)
    {
        $user = $request->user();
        $insignias = \App\Models\InsigniaUsuario::with('insignia')->where('usuario_id', $user->id)->get();
        return view('user.insignias', compact('insignias'));
    }

    public function recompensasPage(Request $request)
    {
        $user = $request->user();
        // filtros simples: q=texto en titulo, min/max costo
        $q = $request->query('q');
        $min = $request->query('min');
        $max = $request->query('max');

        $query = \App\Models\Recompensa::query();
        if ($q) {
            $query->where('titulo', 'like', "%{$q}%");
        }
        if (is_numeric($min)) {
            $query->where('costo_puntos', '>=', (int)$min);
        }
        if (is_numeric($max)) {
            $query->where('costo_puntos', '<=', (int)$max);
        }

        $recompensas = $query->orderBy('costo_puntos')->paginate(10)->withQueryString();
        $canjeadas = \App\Models\UsuarioRecompensa::where('usuario_id', $user->id)->pluck('recompensa_id')->toArray();
        return view('user.recompensas', compact('recompensas','canjeadas'));
    }

    public function basureros(Request $request)
    {
        $user = $request->user();
        $q = $request->query('q');
        $tipo = $request->query('tipo');

        $query = \App\Models\Basurero::where('user_id', $user->id);
        if ($q) {
            $query->where(function($qq) use ($q){
                $qq->where('direccion', 'like', "%{$q}%")->orWhere('nombre', 'like', "%{$q}%");
            });
        }
        if ($tipo) {
            $query->where('tipo', $tipo);
        }

        $basureros = $query->orderBy('created_at','desc')->paginate(8)->withQueryString();
        return view('user.basureros', compact('basureros'));
    }

    public function redeem(Request $request, \App\Models\Recompensa $recompensa)
    {
        $user = $request->user();

        $userPuntos = $user->puntos ?? null;
        if (is_null($userPuntos)) {
            $perfil = \DB::table('perfiles')->where('usuario_id', $user->id)->first();
            $userPuntos = $perfil?->puntos ?? 0;
        }

        if (($userPuntos ?? 0) < ($recompensa->costo_puntos ?? 0)) {
            return back()->with('error', 'No tienes puntos suficientes para canjear esta recompensa.');
        }

        if (isset($user->puntos)) {
            $user->puntos = $user->puntos - $recompensa->costo_puntos;
            $user->save();
        } else {
            \DB::table('perfiles')->where('usuario_id', $user->id)->decrement('puntos', $recompensa->costo_puntos);
        }

        \App\Models\UsuarioRecompensa::create([
            'usuario_id' => $user->id,
            'recompensa_id' => $recompensa->id,
            'canjeado_en' => now(),
        ]);

        return back()->with('success', 'Recompensa canjeada correctamente.');
    }
}
