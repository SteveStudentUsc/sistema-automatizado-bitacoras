<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Equipo;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    private const FILTROS = ['fecha_desde', 'fecha_hasta', 'equipo_id', 'tipo', 'estado'];

    private function consulta(array $filtros)
    {
        return Bitacora::with(['equipo', 'user'])
            ->filtros($filtros)
            ->latest('fecha');
    }

    public function index(Request $request)
    {
        $filtros = $request->only(self::FILTROS);
        $registros = $this->consulta($filtros)->get();

        $porTipo = Bitacora::filtros($filtros)
            ->selectRaw('tipo, COUNT(*) as total')
            ->groupBy('tipo')
            ->pluck('total', 'tipo');

        $porEstado = Bitacora::filtros($filtros)
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('reportes.index', [
            'registros' => $registros,
            'filtros' => $filtros,
            'equipos' => Equipo::activos()->get(),
            'tipos' => Bitacora::TIPOS,
            'estados' => Bitacora::ESTADOS,
            'porTipo' => $porTipo,
            'porEstado' => $porEstado,
        ]);
    }

    public function imprimir(Request $request)
    {
        $filtros = $request->only(self::FILTROS);
        $registros = $this->consulta($filtros)->get();

        return view('reportes.print', compact('registros', 'filtros'));
    }

    public function exportar(Request $request)
    {
        $filtros = $request->only(self::FILTROS);
        $registros = $this->consulta($filtros)->get();

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF"); // BOM para que Excel reconozca UTF-8
        fputcsv($handle, ['ID', 'Fecha', 'Equipo', 'Turno', 'Tipo', 'Título', 'Estado', 'Registrado por'], ';');

        foreach ($registros as $b) {
            fputcsv($handle, [
                $b->id,
                $b->fecha->format('Y-m-d'),
                $b->equipo?->nombre,
                Bitacora::TURNOS[$b->turno] ?? $b->turno,
                Bitacora::TIPOS[$b->tipo] ?? $b->tipo,
                $b->titulo,
                Bitacora::ESTADOS[$b->estado] ?? $b->estado,
                $b->user?->name,
            ], ';');
        }

        rewind($handle);
        $contenido = stream_get_contents($handle);
        fclose($handle);

        return response($contenido, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="bitacoras_'.now()->format('Y_m_d').'.csv"',
            'Cache-Control' => 'no-store',
        ]);
    }
}
