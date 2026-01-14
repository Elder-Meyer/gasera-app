<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Provider;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $providerId = $request->input('provider_id');
        $searchConcept = $request->input('search_concept');

        $incomes = Income::query()
            ->with('provider') // Cargar relación para mostrar nombre del proveedor
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            })
            ->when($providerId, function ($query) use ($providerId) {
                $query->where('provider_id', $providerId);
            })
            ->when($searchConcept, function ($query) use ($searchConcept) {
                $query->where('concept', 'like', "%{$searchConcept}%");
            })
            ->orderBy('date', 'desc')
            ->paginate(15);

        $providers = Provider::orderBy('name')->get();

        return view('incomes.index', compact(
            'incomes',
            'providers',
            'startDate',
            'endDate',
            'providerId',
            'searchConcept'
        ));
    }

    public function create()
    {
        $providers = Provider::orderBy('name')->get();
        return view('incomes.create', compact('providers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_id'   => 'required|exists:providers,id',
            'amount'        => 'required|numeric|min:0.01',
            'concept'       => 'required|string|max:255',
            'date'          => 'required|date',
            'description'   => 'nullable|string|max:1000',
        ]);

        Income::create($validated);

        return redirect()->route('incomes.index')
            ->with('success', 'Ingreso registrado correctamente.');
    }

    public function show(Income $income)
    {
        $income->load('provider');
        return view('incomes.show', compact('income'));
    }

    public function edit(Income $income)
    {
        $providers = Provider::orderBy('name')->get();
        return view('incomes.edit', compact('income', 'providers'));
    }

    public function update(Request $request, Income $income)
    {
        $validated = $request->validate([
            'provider_id'   => 'required|exists:providers,id',
            'amount'        => 'required|numeric|min:0.01',
            'concept'       => 'required|string|max:255',
            'date'          => 'required|date',
            'description'   => 'nullable|string|max:1000',
        ]);

        $income->update($validated);

        return redirect()->route('incomes.index')
            ->with('success', 'Ingreso actualizado correctamente.');
    }

    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()->route('incomes.index')
            ->with('success', 'Ingreso eliminado correctamente.');
    }
}