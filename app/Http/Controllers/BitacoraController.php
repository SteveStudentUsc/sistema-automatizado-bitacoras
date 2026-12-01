<?php

namespace App\Http\Controllers;

use App\Http\Requests\BitacoraRequest;
use App\Models\Auditoria;
use App\Models\Bitacora;
use App\Models\Equipo;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    private const FILTROS = ['fecha_desde', 'fecha_hasta', 'equipo_id', 'tipo', 'estado', 'busqueda'];

    public function index(Request $request)
    {
        $filtros = $request->only(self::FILTROS);
        $bitacoras = Bitacora::with(['equipo', 'user'])
            ->filtros($filtros)
            ->latest('fecha')
            ->paginate(15)
            ->withQueryString();

        return view('bitacoras.index', [
            'bitacoras' => $bitacoras,
            'filtros' => $filtros,
            'equipos' => Equipo::activos()->get(),
            'tipos' => Bitacora::TIPOS,
            'estados' => Bitacora::ESTADOS,
        ]);
    }

    public function create()
    {
        return view('bitacoras.form', [
            'bitacora' => new Bitacora(['fecha' => now()->toDateString(), 'estado' => 'abierta']),
            'equipos' => Equipo::activos()->get(),
            'turnos' => Bitacora::TURNOS,
            'tipos' => Bitacora::TIPOS,
            'estados' => Bitacora::ESTADOS,
        ]);
    }

    public function store(BitacoraRequest $request)
    {
        $datos = $request->validated();
        $datos['user_id'] = $request->user()->id;

        $bitacora = Bitacora::create($datos);
        $this->auditar($bitacora, $request, 'crear', 'Registro de bitácora creado.');

        return redirect()->route('bitacoras.show', $bitacora)
            ->with('success', 'La bitácora se registró correctamente.');
    }

    public function show(Bitacora $bitacora)
    {
        $bitacora->load(['equipo', 'user', 'auditorias.user']);

        return view('bitacoras.show', compact('bitacora'));
    }

    public function edit(Bitacora $bitacora)
    {
        return view('bitacoras.form', [
            'bitacora' => $bitacora,
            'equipos' => Equipo::activos()->get(),
            'turnos' => Bitacora::TURNOS,
            'tipos' => Bitacora::TIPOS,
            'estados' => Bitacora::ESTADOS,
        ]);
    }

    public function update(BitacoraRequest $request, Bitacora $bitacora)
    {
        $bitacora->update($request->validated());
        $this->auditar($bitacora, $request, 'editar', 'Se actualizaron los datos de la bitácora.');

        return redirect()->route('bitacoras.show', $bitacora)
            ->with('success', 'La bitácora se actualizó correctamente.');
    }

    public function destroy(Request $request, Bitacora $bitacora)
    {
        if (! $request->user()->tieneRol(\App\Models\Role::ADMINISTRADOR)) {
            abort(403, 'Solo el administrador puede eliminar bitácoras.');
        }

        $this->auditar($bitacora, $request, 'eliminar', 'Se eliminó la bitácora.');
        $bitacora->delete();

        return redirect()->route('bitacoras.index')
            ->with('success', 'La bitácora se eliminó correctamente.');
    }

    private function auditar(Bitacora $bitacora, Request $request, string $accion, string $detalles): void
    {
        Auditoria::create([
            'bitacora_id' => $bitacora->id,
            'user_id' => $request->user()->id,
            'accion' => $accion,
            'detalles' => $detalles,
            'ip' => $request->ip(),
        ]);
    }
}
