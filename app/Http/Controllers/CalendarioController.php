<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarioController extends Controller
{
    public function index(Request $request): View
    {
        $datos = $request->validate([
            'mes' => ['nullable', 'date_format:Y-m'],
        ]);

        $mes = $datos['mes'] ?? now()->format('Y-m');

        $anio = (int) substr($mes, 0, 4);
        $numeroMes = (int) substr($mes, 5, 2);

        $primerDia = CarbonImmutable::create(
            $anio,
            $numeroMes,
            1,
            0,
            0,
            0
        );

        $inicioCalendario = $primerDia->startOfWeek(
            Carbon::MONDAY
        );

        $finCalendario = $primerDia
            ->endOfMonth()
            ->endOfWeek(Carbon::SUNDAY);

        $oportunidades = Oportunidad::with('categoria')
            ->where('estado', 'disponible')
            ->whereDate(
                'fecha',
                '>=',
                $inicioCalendario->toDateString()
            )
            ->whereDate(
                'fecha',
                '<=',
                $finCalendario->toDateString()
            )
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        $actividadesPorDia = $oportunidades->groupBy(
            function ($oportunidad) {
                return Carbon::parse(
                    $oportunidad->fecha
                )->format('Y-m-d');
            }
        );

        $dias = [];

        for (
            $dia = $inicioCalendario;
            $dia->lte($finCalendario);
            $dia = $dia->addDay()
        ) {
            $dias[] = $dia;
        }

        $mesAnterior = $primerDia
            ->subMonth()
            ->format('Y-m');

        $mesSiguiente = $primerDia
            ->addMonth()
            ->format('Y-m');

        return view('calendario.index', compact(
            'primerDia',
            'dias',
            'actividadesPorDia',
            'mesAnterior',
            'mesSiguiente'
        ));
    }
}
