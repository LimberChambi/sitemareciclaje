<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evidence;
use Illuminate\Support\Facades\Storage;

class EvidenceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tipo_basura' => 'required|string|in:papel,metal,vidrio,plastico,organico,otro',
            'cantidad_kg' => 'required|numeric|min:0.01',
            'comentario' => 'nullable|string',
            'archivo' => 'required|image|max:5120',
        ]);

        $path = $request->file('archivo')->store('evidences','public');

        $e = Evidence::create([
            'user_id' => auth()->id(),
            'tipo_basura' => $request->input('tipo_basura'),
            'cantidad_kg' => $request->input('cantidad_kg'),
            'comentario' => $request->input('comentario'),
            'archivo_path' => $path,
            'estado' => 'pending'
        ]);

        return redirect()->route('evidences.create')->with('success','Evidencia subida correctamente y pendiente de revisión.');
    }

    /**
     * Serve an evidence file securely: only owner or admin can access.
     */
    public function file(Evidence $evidence)
    {
        $user = auth()->user();

        // Allow admin or the owner
        $allowed = false;
        if ($user) {
            if (method_exists($user, 'hasRole') && $user->hasRole('admin')) {
                $allowed = true;
            }
            if ($user->id === $evidence->user_id) {
                $allowed = true;
            }
        }

        if (! $allowed) {
            abort(403, 'Acceso denegado');
        }

        if (! $evidence->archivo_path) {
            abort(404, 'Archivo no encontrado');
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($evidence->archivo_path)) {
            abort(404, 'Archivo no encontrado');
        }

        $fullPath = $disk->path($evidence->archivo_path);

        // Return inline for images, otherwise download
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $imageExts = ['png','jpg','jpeg','gif','webp','svg'];
        if (in_array($ext, $imageExts)) {
            return response()->file($fullPath);
        }

        return response()->download($fullPath);
    }
}
