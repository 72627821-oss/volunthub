<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapaController extends Controller
{
    public function index(Request $request): View
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'ubicacion' => ['nullable', 'string', 'max:100'],
        ]);

        $buscar = trim($datos['buscar'] ?? '');
        $ubicacion = trim($datos['ubicacion'] ?? '');

        $oportunidades = Oportunidad::with([
                'categoria',
                'organizacion'
            ])
            ->where('estado', 'disponible')
            ->whereDate('fecha', '>=', now()->toDateString())
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('titulo', 'like', "%{$buscar}%")
                      ->orWhere('descripcion', 'like', "%{$buscar}%")
                      ->orWhereHas('categoria', function ($c) use ($buscar) {
                          $c->where('nombre', 'like', "%{$buscar}%");
                      });
                });
            })
            ->when($ubicacion !== '', function ($query) use ($ubicacion) {
                $query->where('ubicacion', 'like', "%{$ubicacion}%");
            })
            ->orderBy('fecha')
            ->paginate(12)
            ->withQueryString();

        return view('mapa.index', compact(
            'oportunidades',
            'buscar',
            'ubicacion'
        ));
    }
}
