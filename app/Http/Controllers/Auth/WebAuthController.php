<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use function session;

class WebAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            session()->flash('success', 'Has iniciado sesión correctamente.');

            // Si hay una intended URL (por ejemplo: acceso a /admin/*), respetarla
            $intended = session()->pull('url.intended');
            if ($intended) {
                return redirect()->to($intended);
            }

            // Si el usuario tiene rol admin, enviarlo al panel admin
            $user = Auth::user();
            if (method_exists($user, 'hasRole') && $user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            }

            // Por defecto, al dashboard de usuario
            return redirect()->route('home');
        }

        // Log para diagnóstico: quien intentó iniciar sesión y por qué falló
        try {
            $attemptEmail = $data['email'] ?? null;
            $attemptPassword = $request->input('password');
            $found = User::where('email', $attemptEmail)->first();
            if ($found) {
                $pwMatches = Hash::check($attemptPassword, $found->password) ? 'YES' : 'NO';
                Log::warning('Login failed for email: '.$attemptEmail.'; user_found=YES; password_matches='.$pwMatches.'; user_id='.$found->id);
            } else {
                Log::warning('Login failed for email: '.$attemptEmail.'; user_found=NO');
            }
        } catch (\Exception $e) {
            Log::error('Error during login diagnostic: '.$e->getMessage());
        }

        return back()->withErrors(['email' => 'Las credenciales no coinciden.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Crear perfil asociado con puntos iniciales
        if (method_exists($user, 'perfil')) {
            // si el modelo User tiene relación perfil, usarla
            try {
                $user->perfil()->create(["display_name" => $user->name, 'telefono' => null, 'puntos' => 0]);
            } catch (\Exception $e) {
                // Si falla, crear directamente en la tabla perfiles
                DB::table('perfiles')->insert(['usuario_id' => $user->id, 'display_name' => $user->name, 'puntos' => 0, 'created_at' => now(), 'updated_at' => now()]);
            }
        } else {
            DB::table('perfiles')->insert(['usuario_id' => $user->id, 'display_name' => $user->name, 'puntos' => 0, 'created_at' => now(), 'updated_at' => now()]);
        }

        // Asignar rol 'usuario' por defecto si la función existe
        if (method_exists($user, 'assignRole')) {
            try {
                $user->assignRole('usuario');
            } catch (\Exception $e) {
                // ignorar fallos silenciosamente (seeder/roles puede no existir en instalaciones previas)
            }
        }

        Auth::login($user);
    session()->flash('success', 'Cuenta creada con éxito. Bienvenido.');
        return redirect('/home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
