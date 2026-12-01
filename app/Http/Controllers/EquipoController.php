<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::withCount('bitacoras')->orderBy('codigo')->paginate(15);

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        return view('equipos.form', ['equipo' => new Equipo(['activo' => true])]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        Equipo::create($datos);

        return redirect()->route('equipos.index')->with('success', 'El equipo se creó correctamente.');
    }

    public function show(Equipo $equipo)
    {
        return redirect()->route('equipos.edit', $equipo);
    }

    public function edit(Equipo $equipo)
    {
        return view('equipos.form', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $equipo->update($this->validar($request, $equipo->id));

        return redirect()->route('equipos.index')->with('success', 'El equipo se actualizó correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        if ($equipo->bitacoras()->exists()) {
            return back()->with('error', 'No se puede eliminar un equipo con bitácoras asociadas.');
        }

        $equipo->delete();

        return redirect()->route('equipos.index')->with('success', 'El equipo se eliminó correctamente.');
    }

    private function validar(Request $request, ?int $id = null): array
    {
        $reglaCodigo = 'required|string|max:30|unique:equipos,codigo';
        if ($id) {
            $reglaCodigo .= ','.$id;
        }

        return $request->validate([
            'codigo' => $reglaCodigo,
            'nombre' => 'required|string|max:120',
            'area' => 'nullable|string|max:80',
            'descripcion' => 'nullable|string|max:500',
            'activo' => 'boolean',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'unique' => 'El código ya está registrado.',
        ]) + ['activo' => $request->boolean('activo')];
    }
}
