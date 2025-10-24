<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\WebAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirigir la raíz hacia el dashboard si el usuario está autenticado, o al login si no.
use Illuminate\Support\Facades\Auth as RouteAuth;
Route::get('/', function () {
    if (RouteAuth::check()) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
});

// Rutas de autenticación web simples
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);

// Dashboard admin
use App\Models\User;
use App\Models\Recompensa;
use App\Models\Insignia;
use App\Models\Basurero;
use App\Models\Evidence;

Route::middleware(['auth','role:admin'])->get('/admin/dashboard', function () {
    $usersCount = User::count();
    $recompensasCount = Recompensa::count();
    $insigniasCount = Insignia::count();
    $basurerosCount = Basurero::count();
    $evidencesCount = Evidence::count();
    // Evidencias por día (últimos 30 días)
    $start = now()->subDays(29)->startOfDay();
    $rows = Evidence::selectRaw("DATE(created_at) as day, count(*) as cnt")
        ->where('created_at', '>=', $start)
        ->groupBy('day')
        ->orderBy('day')
        ->get();
    $evidenceDays = [];
    foreach ($rows as $r) {
        $evidenceDays[$r->day] = (int) $r->cnt;
    }
    // Notifications: recent evidences and new users (merge and sort)
    $recentEvidences = Evidence::latest()->take(6)->get()->map(function($e){
        return [
            'type' => 'evidence',
            'title' => 'Nueva evidencia enviada',
            'message' => ($e->user? $e->user->name : 'Usuario') . ' subió una evidencia',
            'created_at' => $e->created_at,
            // link to the evidence show page (admin)
            'link' => route('admin.evidences.show', $e->id)
        ];
    })->toArray();

    $recentUsers = User::latest()->take(6)->get()->map(function($u){
        return [
            'type' => 'user',
            'title' => 'Nuevo usuario registrado',
            'message' => $u->name . ' se registró',
            'created_at' => $u->created_at,
            'link' => route('admin.users.edit', $u->id)
        ];
    })->toArray();

    $notifications = array_merge($recentEvidences, $recentUsers);
    usort($notifications, function($a,$b){
        return strtotime($b['created_at']) <=> strtotime($a['created_at']);
    });
    $notifications = array_slice($notifications, 0, 6);
    return view('admin.dashboard', compact('usersCount','recompensasCount','insigniasCount','basurerosCount','evidencesCount','evidenceDays','notifications'));
})->name('admin.dashboard');
Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'register']);
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');


use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

Route::get('/home', [UserDashboardController::class, 'index'])->middleware('auth')->name('home');

// Ruta para ver todas las evidencias del usuario (propia)
Route::middleware('auth')->get('/my-evidences', [UserDashboardController::class, 'userEvidences'])->name('evidences.mine');

// Ruta para canjear recompensas (user area)
Route::middleware('auth')->post('/recompensas/{recompensa}/redeem', [UserDashboardController::class, 'redeem'])->name('recompensas.redeem');

// Páginas del área user
Route::middleware('auth')->get('/user/retos', [UserDashboardController::class, 'retos'])->name('user.retos');
Route::middleware('auth')->get('/user/insignias', [UserDashboardController::class, 'insigniasPage'])->name('user.insignias');
Route::middleware('auth')->get('/user/recompensas', [UserDashboardController::class, 'recompensasPage'])->name('user.recompensas');
Route::middleware('auth')->get('/user/basureros', [UserDashboardController::class, 'basureros'])->name('user.basureros');
// Formulario para que el usuario registre un basurero
use App\Http\Controllers\User\BasureroController as UserBasureroController;
Route::middleware('auth')->get('/user/basureros/create', [UserBasureroController::class, 'create'])->name('user.basureros.create');
Route::middleware('auth')->post('/user/basureros', [UserBasureroController::class, 'store'])->name('user.basureros.store');

// Panel administrativo para gestionar roles (solo admin)
use App\Http\Controllers\Admin\RoleController;

use App\Http\Controllers\Admin\RecompensaController;
use App\Http\Controllers\Admin\InsigniaController;

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // dashboard route handled above (we compute counts there). Do not redefine here to avoid missing data.

    // CRUD Usuarios
    Route::get('/users', [RoleController::class, 'index'])->name('users.index');
    Route::get('/users/create', [RoleController::class, 'create'])->name('users.create');
    Route::post('/users', [RoleController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [RoleController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [RoleController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [RoleController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-role', [RoleController::class, 'toggleRole'])->name('users.toggleRole');


    // CRUD Recompensas
    Route::get('/recompensas', [RecompensaController::class, 'index'])->name('recompensas.index');
    Route::get('/recompensas/create', [RecompensaController::class, 'create'])->name('recompensas.create');
    Route::post('/recompensas', [RecompensaController::class, 'store'])->name('recompensas.store');
    Route::get('/recompensas/{recompensa}/edit', [RecompensaController::class, 'edit'])->name('recompensas.edit');
    Route::put('/recompensas/{recompensa}', [RecompensaController::class, 'update'])->name('recompensas.update');
    Route::delete('/recompensas/{recompensa}', [RecompensaController::class, 'destroy'])->name('recompensas.destroy');

    // CRUD Insignias
    Route::get('/insignias', [InsigniaController::class, 'index'])->name('insignias.index');
    Route::get('/insignias/create', [InsigniaController::class, 'create'])->name('insignias.create');
    Route::post('/insignias', [InsigniaController::class, 'store'])->name('insignias.store');
    Route::get('/insignias/{insignia}/edit', [InsigniaController::class, 'edit'])->name('insignias.edit');
    Route::put('/insignias/{insignia}', [InsigniaController::class, 'update'])->name('insignias.update');
    Route::delete('/insignias/{insignia}', [InsigniaController::class, 'destroy'])->name('insignias.destroy');

    // Evidencias (revisión por admin)
    Route::get('/evidences', [\App\Http\Controllers\Admin\EvidenceController::class, 'index'])->name('evidences.index');
    Route::get('/evidences/{evidence}', [\App\Http\Controllers\Admin\EvidenceController::class, 'show'])->name('evidences.show');
    Route::post('/evidences/{evidence}/approve', [\App\Http\Controllers\Admin\EvidenceController::class, 'approve'])->name('evidences.approve');
    Route::post('/evidences/{evidence}/reject', [\App\Http\Controllers\Admin\EvidenceController::class, 'reject'])->name('evidences.reject');
    Route::get('/evidences/users', [\App\Http\Controllers\Admin\EvidenceController::class, 'users'])->name('evidences.users');
    Route::get('/evidences/user/{user}', [\App\Http\Controllers\Admin\EvidenceController::class, 'userEvidences'])->name('evidences.user');
    // Basureros
    Route::get('/basureros', [\App\Http\Controllers\Admin\BasureroController::class, 'index'])->name('basureros.index');
});

// Rutas para usuarios subir evidencia
use App\Http\Controllers\EvidenceController as PublicEvidenceController;
Route::middleware(['auth'])->group(function () {
    Route::get('/evidences/create', function() { return view('evidence.create'); })->name('evidences.create');
    Route::post('/evidences', [PublicEvidenceController::class, 'store'])->name('evidences.store');
    // Servir archivos de evidencia de forma segura (propietario o admin)
    Route::get('/evidences/{evidence}/file', [PublicEvidenceController::class, 'file'])->name('evidences.file');
});
