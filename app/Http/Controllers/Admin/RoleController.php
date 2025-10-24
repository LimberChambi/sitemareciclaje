<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = User::with('roles')->orderBy('id');
        if ($q) {
            $query->where(function($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            });
        }
        $users = $query->paginate(15);
        $roles = Role::orderBy('name')->get();
        return view('admin.users.index', compact('users', 'roles', 'q'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
        $role = Role::where('name', $data['role'])->first();
        if ($role) {
            $user->roles()->syncWithoutDetaching([$role->id]);
        }
        return redirect()->route('admin.users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|string',
        ]);
        $user->name = $data['name'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }
        $user->save();
        $role = Role::where('name', $data['role'])->first();
        if ($role) {
            $user->roles()->sync([$role->id]);
        }
        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Protección: no eliminar a Limber ni al último admin
        if (strtolower($user->email) === 'limberchambiquisp2255@gmail.com') {
            return back()->withErrors(['user' => 'No está permitido eliminar al usuario Limber.']);
        }
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole && $user->hasRole('admin')) {
            $adminCount = $adminRole->users()->count();
            if ($adminCount <= 1) {
                return back()->withErrors(['user' => 'No es posible eliminar el último administrador.']);
            }
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado correctamente.');
    }

    public function toggleRole(Request $request, $userId)
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        $user = User::findOrFail($userId);
        $role = Role::where('name', $request->input('role'))->firstOrFail();

        // Si se intenta remover el rol
        if ($user->hasRole($role->name)) {
            // Protección 1: impedir quitar admin al usuario Limber por su email
            if ($role->name === 'admin' && strtolower($user->email) === 'limberchambiquisp2255@gmail.com') {
                return back()->withErrors(['role' => 'No está permitido quitar el rol admin al usuario Limber.']);
            }

            // Protección 2: impedir dejar la app sin administradores
            if ($role->name === 'admin') {
                $adminCount = $role->users()->count();
                if ($adminCount <= 1) {
                    return back()->withErrors(['role' => 'No es posible remover el último administrador.']);
                }
            }

            $user->roles()->detach($role->id);
            return back()->with('success', "Rol '{$role->name}' removido de {$user->name}.");
        }

        // Asignar rol
        $user->roles()->syncWithoutDetaching([$role->id]);
        return back()->with('success', "Rol '{$role->name}' asignado a {$user->name}.");
    }
}
