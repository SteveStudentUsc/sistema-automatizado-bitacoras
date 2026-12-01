<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('role')->orderBy('name')->paginate(15);

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.form', [
            'usuario' => new User(['activo' => true]),
            'roles' => Role::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        User::create($datos);

        return redirect()->route('usuarios.index')->with('success', 'El usuario se creó correctamente.');
    }

    public function show(User $usuario)
    {
        return redirect()->route('usuarios.edit', $usuario);
    }

    public function edit(User $usuario)
    {
        return view('usuarios.form', [
            'usuario' => $usuario,
            'roles' => Role::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $this->validar($request, $usuario->id);
        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('success', 'El usuario se actualizó correctamente.');
    }

    public function destroy(User $usuario)
    {
        if ($usuario->bitacoras()->exists() || $usuario->auditorias()->exists()) {
            return back()->with('error', 'No se puede eliminar un usuario con registros asociados; desactívelo.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'El usuario se eliminó correctamente.');
    }

    private function validar(Request $request, ?int $id = null): array
    {
        $emailRule = 'required|email|unique:users,email';
        if ($id) {
            $emailRule .= ','.$id;
        }

        $datos = $request->validate([
            'name' => 'required|string|max:120',
            'email' => $emailRule,
            'role_id' => 'required|exists:roles,id',
            'password' => $id ? 'nullable|string|min:8' : 'required|string|min:8',
            'activo' => 'boolean',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'unique' => 'El correo ya está registrado.',
            'min' => 'La contraseña debe tener al menos :min caracteres.',
        ]);

        $datos['activo'] = $request->boolean('activo');

        return $datos;
    }
}
