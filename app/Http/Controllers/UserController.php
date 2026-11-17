<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    private const ROLES = 'administrador,director,docente';

    public function index()
    {
        $usuarios = User::orderBy('name')->paginate(10);

        return view('users.index', compact('usuarios'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'rol'      => ['required', 'in:' . self::ROLES],
        ]);

        (new User())->forceFill([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => Hash::make($data['password']),
            'rol'               => $data['rol'],
            'email_verified_at' => now(),
        ])->save();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'rol'      => ['required', 'in:' . self::ROLES],
        ]);

        // Evita quitarle el rol al último administrador
        if (
            $user->rol === 'administrador'
            && $data['rol'] !== 'administrador'
            && User::where('rol', 'administrador')->count() <= 1
        ) {
            return back()
                ->withInput()
                ->with('error', 'Debe existir al menos un administrador.');
        }

        $user->forceFill([
            'name'  => $data['name'],
            'email' => $data['email'],
            'rol'   => $data['rol'],
        ]);

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        if (
            $user->rol === 'administrador'
            && User::where('rol', 'administrador')->count() <= 1
        ) {
            return back()->with('error', 'Debe existir al menos un administrador.');
        }

        $user->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}