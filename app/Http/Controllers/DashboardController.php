<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Equipo;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'bitacoras' => Bitacora::count(),
            'abiertas' => Bitacora::where('estado', 'abierta')->count(),
            'en_proceso' => Bitacora::where('estado', 'en_proceso')->count(),
            'cerradas' => Bitacora::where('estado', 'cerrada')->count(),
            'equipos' => Equipo::where('activo', true)->count(),
            'usuarios' => User::where('activo', true)->count(),
        ];

        $recientes = Bitacora::with(['equipo', 'user'])
            ->latest('fecha')
            ->take(8)
            ->get();

        $porTipo = Bitacora::selectRaw('tipo, COUNT(*) as total')
            ->groupBy('tipo')
            ->pluck('total', 'tipo');

        return view('dashboard', compact('stats', 'recientes', 'porTipo'));
    }
}
