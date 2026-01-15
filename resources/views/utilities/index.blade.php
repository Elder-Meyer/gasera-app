@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-4 md:py-8 max-w-7xl">
        <!-- Título principal -->
        <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900 mb-5 md:mb-10 text-center">
            Resumen por Proveedor
        </h1>

        <!-- Filtros - Tarjeta elevada con colapsable en móvil -->
        <div x-data="{ filtersOpen: false }" class="bg-white rounded-xl shadow-md border border-neutral-200 overflow-hidden mb-4">
            <!-- Cabecera del colapsable (visible siempre) -->
            <div class="flex items-center justify-between px-6 py-4 bg-neutral-50 border-b border-neutral-200 md:hidden">
                <h3 class="text-lg font-medium text-neutral-800">Filtros</h3>
                <button @click="filtersOpen = !filtersOpen"
                        class="text-neutral-600 hover:text-neutral-900 focus:outline-none transition duration-200"
                        aria-expanded="filtersOpen" aria-controls="filters-content">
                    <span x-text="filtersOpen ? 'Ocultar' : 'Mostrar filtros'"></span>
                    <svg x-show="!filtersOpen" class="h-5 w-5 inline ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                    <svg x-show="filtersOpen" class="h-5 w-5 inline ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                </button>
            </div>

            <!-- Contenido de filtros - colapsable en móvil, siempre visible en md+ -->
            <div 
                x-show="filtersOpen || window.innerWidth >= 768" 
                x-cloak
                @resize.window="if (window.innerWidth >= 768) filtersOpen = true"
                x-init="$watch('$window.innerWidth', value => { if (value >= 768) filtersOpen = true })"
                id="filters-content"
                class="p-6 md:p-8 transition-all duration-300 ease-in-out">
                <form method="GET" action="{{ route('utilities.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 md:gap-6">
                    <!-- Desde -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-neutral-700 mb-2">
                            Desde
                        </label>
                        <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                            class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200">
                    </div>

                    <!-- Hasta -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-neutral-700 mb-2">
                            Hasta
                        </label>
                        <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                            class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200">
                    </div>

                    <!-- Proveedor -->
                    <div>
                        <label for="provider_id" class="block text-sm font-medium text-neutral-700 mb-2">
                            Proveedor
                        </label>
                        <select id="provider_id" name="provider_id"
                                class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200">
                            <option value="">Todos</option>
                            @foreach($allProviders as $prov)
                                <option value="{{ $prov->id }}" {{ $providerId == $prov->id ? 'selected' : '' }}>
                                    {{ $prov->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex items-end gap-4 md:flex-row flex-col">
                        <button type="submit"
                                class="flex-1 md:flex-none bg-primary-600 hover:bg-primary-700 text-white font-medium px-6 py-3 rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition duration-200">
                            Aplicar Filtros
                        </button>
                    </div>
                    @if($startDate || $endDate || $providerId)
                        <a href="{{ route('utilities.index') }}"
                        class="text-primary-600 hover:text-primary-800 underline font-medium transition duration-200 self-start md:self-end">
                            Limpiar filtros
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Tarjetas de resumen global - Elevadas con borde de color -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6 mb-4">
            <!-- Ingresos -->
            <div class="bg-white rounded-xl shadow-md border-l-4 border-secondary-500 p-6">
                <h3 class="text-lg font-medium text-neutral-700 mb-3">Total Ingresos</h3>
                <p class="text-3xl font-bold text-secondary-600">
                    ${{ number_format($totalIncomes, 2) }}
                </p>
            </div>

            <!-- Gastos -->
            <div class="bg-white rounded-xl shadow-md border-l-4 border-accent-500 p-6">
                <h3 class="text-lg font-medium text-neutral-700 mb-3">Total Gastos</h3>
                <p class="text-3xl font-bold text-accent-600">
                    ${{ number_format($totalExpenses, 2) }}
                </p>
            </div>

            <!-- Utilidad Bruta -->
            <div class="bg-white rounded-xl shadow-md border-l-4 {{ $utilidadBrutaGlobal >= 0 ? 'border-secondary-500' : 'border-accent-500' }} p-6">
                <h3 class="text-lg font-medium text-neutral-700 mb-3">Utilidad Bruta</h3>
                <p class="text-3xl font-bold {{ $utilidadBrutaGlobal >= 0 ? 'text-secondary-600' : 'text-accent-600' }}">
                    ${{ number_format($utilidadBrutaGlobal, 2) }}
                </p>
            </div>
        </div>

        <!-- Tabla por proveedor - Scroll horizontal + sticky header + textos truncados -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto max-h-[95dvh] overflow-y-auto custom-scrollbar">
                <table class="min-w-[900px] md:min-w-full divide-y divide-neutral-200 table-fixed w-full">
                    <thead class="bg-neutral-50 sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-left text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-48 md:w-64">
                                <div class="truncate" title="Proveedor">Proveedor</div>
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-right text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-32 md:w-40">
                                Ingresos
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-right text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-32 md:w-40">
                                Gastos
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-right text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-36 md:w-44">
                                Utilidad Bruta
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-center text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-28 md:w-32">
                                Detalle
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 bg-white">
                        @forelse($providers as $provider)
                            @php
                                $provIncomes = $provider->incomes->sum('amount');
                                $provExpenses = $provider->expenses->sum('amount');
                                $provUtilidad = $provIncomes - $provExpenses;
                            @endphp

                            <!-- Fila principal -->
                            <tbody x-data="{ open: false }" class="hover:bg-neutral-50 transition duration-200">
                                <tr class="hover:bg-neutral-50 transition duration-150">
                                    <td class="px-4 py-4 md:px-6 md:py-5 text-sm font-medium text-neutral-900">
                                        <div class="truncate max-w-[180px] md:max-w-[240px]" title="{{ $provider->name }}">
                                            {{ $provider->name }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 md:px-6 md:py-5 text-right text-sm font-medium text-secondary-700 whitespace-nowrap">
                                        ${{ number_format($provIncomes, 2) }}
                                    </td>
                                    <td class="px-4 py-4 md:px-6 md:py-5 text-right text-sm font-medium text-accent-700 whitespace-nowrap">
                                        ${{ number_format($provExpenses, 2) }}
                                    </td>
                                    <td class="px-4 py-4 md:px-6 md:py-5 text-right text-sm font-bold {{ $provUtilidad >= 0 ? 'text-secondary-700' : 'text-accent-700' }} whitespace-nowrap">
                                        ${{ number_format($provUtilidad, 2) }}
                                    </td>
                                    <td class="px-4 py-4 md:px-6 md:py-5 text-center">
                                        <button @click="open = !open"
                                                class="text-primary-600 hover:text-primary-800 font-medium transition duration-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 rounded px-3 py-1 text-sm md:text-base"
                                                aria-label="Ver u ocultar detalle">
                                            <span x-text="open ? 'Ocultar' : 'Ver'"></span>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Fila expandible -->
                                <tr x-show="open" class="bg-neutral-50 transition-all duration-300 ease-in-out">
                                    <td colspan="5" class="px-4 py-4 md:px-6 md:py-6">
                                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-8">
                                            <!-- Ingresos -->
                                            <div class="bg-white rounded-lg shadow-sm p-4 md:p-5">
                                                <h4 class="font-semibold text-secondary-700 mb-3 md:mb-4 text-base md:text-lg">
                                                    Ingresos ({{ $provider->incomes->count() }})
                                                </h4>
                                                @if($provider->incomes->isNotEmpty())
                                                    <ul class="space-y-3 md:space-y-4 text-sm">
                                                        @foreach($provider->incomes as $income)
                                                            <li class="border-l-4 border-secondary-300 pl-4">
                                                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-baseline gap-1 sm:gap-0">
                                                                    <span class="font-medium text-neutral-900 truncate max-w-[180px] sm:max-w-none" title="{{ $income->date->format('d/m/Y') }}">
                                                                        {{ $income->date->format('d/m/Y') }}
                                                                    </span>
                                                                    <span class="font-bold text-secondary-700 whitespace-nowrap">
                                                                        ${{ number_format($income->amount, 2) }}
                                                                    </span>
                                                                </div>
                                                                <div class="text-neutral-700 truncate max-w-[220px]" title="{{ $income->concept }}">
                                                                    {{ $income->concept }}
                                                                </div>
                                                                @if($income->description)
                                                                    <p class="text-neutral-600 text-xs mt-1 italic truncate max-w-[220px]" title="{{ $income->description }}">
                                                                        {{ $income->description }}
                                                                    </p>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p class="text-neutral-500 italic text-center py-6">
                                                        No hay ingresos en este período
                                                    </p>
                                                @endif
                                            </div>

                                            <!-- Gastos (igual que ingresos pero con accent) -->
                                            <div class="bg-white rounded-lg shadow-sm p-4 md:p-5">
                                                <h4 class="font-semibold text-accent-700 mb-3 md:mb-4 text-base md:text-lg">
                                                    Gastos ({{ $provider->expenses->count() }})
                                                </h4>
                                                @if($provider->expenses->isNotEmpty())
                                                    <ul class="space-y-3 md:space-y-4 text-sm">
                                                        @foreach($provider->expenses as $expense)
                                                            <li class="border-l-4 border-accent-300 pl-4">
                                                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-baseline gap-1 sm:gap-0">
                                                                    <span class="font-medium text-neutral-900 truncate max-w-[180px] sm:max-w-none" title="{{ $expense->date->format('d/m/Y') }}">
                                                                        {{ $expense->date->format('d/m/Y') }}
                                                                    </span>
                                                                    <span class="font-bold text-accent-700 whitespace-nowrap">
                                                                        ${{ number_format($expense->amount, 2) }}
                                                                    </span>
                                                                </div>
                                                                <div class="text-neutral-700 truncate max-w-[220px]" title="{{ $expense->concept }}">
                                                                    {{ $expense->concept }}
                                                                </div>
                                                                @if($expense->description)
                                                                    <p class="text-neutral-600 text-xs mt-1 italic truncate max-w-[220px]" title="{{ $expense->description }}">
                                                                        {{ $expense->description }}
                                                                    </p>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p class="text-neutral-500 italic text-center py-6">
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
                                <td colspan="5" class="px-6 py-16 text-center text-neutral-600 text-base md:text-lg">
                                    No hay datos para mostrar con los filtros aplicados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection