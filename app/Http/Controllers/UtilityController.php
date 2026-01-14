<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;

class UtilityController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $providerId = $request->input('provider_id');

        // Obtener proveedores con sus movimientos filtrados
        $providersQuery = Provider::query()
            ->with(['incomes' => function ($q) use ($startDate, $endDate) {
                if ($startDate && $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate]);
                }
            }, 'expenses' => function ($q) use ($startDate, $endDate) {
                if ($startDate && $endDate) {
                    $q->whereBetween('date', [$startDate, $endDate]);
                }
            }])
            ->when($providerId, fn($q) => $q->where('id', $providerId));

        $providers = $providersQuery->get();

        // Cálculos globales
        $totalIncomes = $providers->sum(function ($provider) {
            return $provider->incomes->sum('amount');
        });

        $totalExpenses = $providers->sum(function ($provider) {
            return $provider->expenses->sum('amount');
        });

        $utilidadBrutaGlobal = $totalIncomes - $totalExpenses;

        // Preparar lista de proveedores para el select de filtro
        $allProviders = Provider::orderBy('name')->get();

        return view('utilities.index', compact(
            'providers',
            'totalIncomes',
            'totalExpenses',
            'utilidadBrutaGlobal',
            'startDate',
            'endDate',
            'providerId',
            'allProviders'
        ));
    }
}