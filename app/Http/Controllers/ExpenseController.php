<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Provider;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $providerId = $request->input('provider_id');
        $searchConcept = $request->input('search_concept');

        $expenses = Expense::query()
            ->with('provider')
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

        return view('expenses.index', compact(
            'expenses',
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
        return view('expenses.create', compact('providers'));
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

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto registrado correctamente.');
    }

    public function show(Expense $expense)
    {
        $expense->load('provider');
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $providers = Provider::orderBy('name')->get();
        return view('expenses.edit', compact('expense', 'providers'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'provider_id'   => 'required|exists:providers,id',
            'amount'        => 'required|numeric|min:0.01',
            'concept'       => 'required|string|max:255',
            'date'          => 'required|date',
            'description'   => 'nullable|string|max:1000',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto actualizado correctamente.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto eliminado correctamente.');
    }
}