@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Utilidades - Resumen por Proveedor</h1>

        <!-- Filtros -->
        <form method="GET" action="{{ route('utilities.index') }}" class="mb-10 bg-white p-6 rounded-xl shadow-lg">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Desde</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hasta</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Proveedor</label>
                    <select name="provider_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="">Todos los proveedores</option>
                        @foreach($allProviders as $prov)
                            <option value="{{ $prov->id }}" {{ $providerId == $prov->id ? 'selected' : '' }}>
                                {{ $prov->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-4">
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg transition w-full md:w-auto">
                        Aplicar Filtros
                    </button>
                    @if($startDate || $endDate || $providerId)
                        <a href="{{ route('utilities.index') }}"
                           class="text-indigo-600 hover:text-indigo-800 underline text-sm self-center">
                            Limpiar
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Tarjetas de resumen global -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Ingresos</h3>
                <p class="text-3xl font-bold text-green-700">${{ number_format($totalIncomes, 2) }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Gastos</h3>
                <p class="text-3xl font-bold text-red-700">${{ number_format($totalExpenses, 2) }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 {{ $utilidadBrutaGlobal >= 0 ? 'border-green-500' : 'border-red-500' }}">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Utilidad Bruta</h3>
                <p class="text-3xl font-bold {{ $utilidadBrutaGlobal >= 0 ? 'text-green-700' : 'text-red-700' }}">
                    ${{ number_format($utilidadBrutaGlobal, 2) }}
                </p>
            </div>
        </div>

        <!-- Tabla por proveedor -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase">Proveedor</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 uppercase">Ingresos</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 uppercase">Gastos</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 uppercase">Utilidad Bruta</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700 uppercase">Detalle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($providers as $provider)
                        @php
                            $provIncomes = $provider->incomes->sum('amount');
                            $provExpenses = $provider->expenses->sum('amount');
                            $provUtilidad = $provIncomes - $provExpenses;
                        @endphp

                        <!-- Fila principal del proveedor -->
                        <tbody x-data="{ open: false }" class="hover:bg-gray-50 transition duration-150">
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-5 text-sm font-medium text-gray-900">{{ $provider->name }}</td>
                                <td class="px-6 py-5 text-right text-sm font-medium text-green-700">${{ number_format($provIncomes, 2) }}</td>
                                <td class="px-6 py-5 text-right text-sm font-medium text-red-700">${{ number_format($provExpenses, 2) }}</td>
                                <td class="px-6 py-5 text-right text-sm font-bold {{ $provUtilidad >= 0 ? 'text-green-700' : 'text-red-700' }}">${{ number_format($provUtilidad, 2) }}</td>
                                <td class="px-6 py-5 text-center">
                                    <button @click="open = !open" class="text-indigo-600 hover:text-indigo-800 font-medium transition focus:outline-none">
                                        <span x-text="open ? 'Ocultar' : 'Ver'"></span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Fila expandible (detalle) - SOLO visible cuando open = true -->
                            <tr x-show="open" class="bg-gray-50 transition-all duration-300 ease-in-out">
                                <td colspan="5" class="px-6 py-6">
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                        <!-- Ingresos -->
                                        <div>
                                            <h4 class="font-semibold text-green-700 mb-3 text-lg">
                                                Ingresos ({{ $provider->incomes->count() }})
                                            </h4>
                                            @if($provider->incomes->isNotEmpty())
                                                <ul class="space-y-3 text-sm">
                                                    @foreach($provider->incomes as $income)
                                                        <li class="bg-white p-3 rounded-lg shadow-sm">
                                                            <span class="font-medium">{{ $income->date->format('d/m/Y') }}</span> —
                                                            <span class="text-gray-700">{{ $income->concept }}</span>
                                                            <span class="float-right font-bold text-green-700">
                                                                ${{ number_format($income->amount, 2) }}
                                                            </span>
                                                            @if($income->description)
                                                                <p class="text-gray-600 mt-1 text-xs italic">
                                                                    {{ $income->description }}
                                                                </p>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-gray-500 italic text-center py-4">
                                                    No hay ingresos en este período
                                                </p>
                                            @endif
                                        </div>
    
                                        <!-- Gastos -->
                                        <div>
                                            <h4 class="font-semibold text-red-700 mb-3 text-lg">
                                                Gastos ({{ $provider->expenses->count() }})
                                            </h4>
                                            @if($provider->expenses->isNotEmpty())
                                                <ul class="space-y-3 text-sm">
                                                    @foreach($provider->expenses as $expense)
                                                        <li class="bg-white p-3 rounded-lg shadow-sm">
                                                            <span class="font-medium">{{ $expense->date->format('d/m/Y') }}</span> —
                                                            <span class="text-gray-700">{{ $expense->concept }}</span>
                                                            <span class="float-right font-bold text-red-700">
                                                                ${{ number_format($expense->amount, 2) }}
                                                            </span>
                                                            @if($expense->description)
                                                                <p class="text-gray-600 mt-1 text-xs italic">
                                                                    {{ $expense->description }}
                                                                </p>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-gray-500 italic text-center py-4">
                                                    No hay gastos en este período
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>


                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-600 text-lg">
                                No hay datos para mostrar con los filtros aplicados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection