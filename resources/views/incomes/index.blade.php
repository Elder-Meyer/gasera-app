@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-4 md:py-8 max-w-7xl">
        <!-- Encabezado con título y botón nuevo -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-5 md:mb-8 gap-4">
            <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900">
                Gestión de Ingresos
            </h1>
            <a href="{{ route('incomes.create') }}"
               class="inline-flex items-center bg-secondary-600 hover:bg-secondary-700 text-white font-medium px-5 py-2.5 md:px-6 md:py-3 rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:ring-offset-2 transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Registrar Nuevo Ingreso
            </a>
        </div>

        <!-- Filtros - Tarjeta elevada con colapsable en móvil -->
        <div x-data="{ filtersOpen: false }" class="bg-white rounded-xl shadow-md border border-neutral-200 overflow-hidden mb-6 md:mb-10">
            <!-- Cabecera del colapsable (solo móvil) -->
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

            <!-- Contenido de filtros -->
            <div 
                x-show="filtersOpen || window.innerWidth >= 768" 
                x-cloak
                @resize.window="if (window.innerWidth >= 768) filtersOpen = true"
                x-init="$watch('$window.innerWidth', value => { if (value >= 768) filtersOpen = true })"
                id="filters-content"
                class="p-6 md:p-8 transition-all duration-300 ease-in-out">
                <form method="GET" action="{{ route('incomes.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 md:gap-6">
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
                            @foreach($providers as $provider)
                                <option value="{{ $provider->id }}" {{ $providerId == $provider->id ? 'selected' : '' }}>
                                    {{ $provider->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-end gap-3 md:gap-4">
                        <button type="submit"
                                class="flex-1 sm:flex-none bg-primary-600 hover:bg-primary-700 text-white font-medium px-6 py-3 rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition duration-200">
                            Filtrar
                        </button>

                        @if($startDate || $endDate || $providerId)
                            <a href="{{ route('incomes.index') }}"
                               class="text-primary-600 hover:text-primary-800 underline font-medium transition duration-200 self-start sm:self-end">
                                Limpiar filtros
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de ingresos -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto max-h-[95dvh] custom-scrollbar">
                <table class="min-w-[900px] md:min-w-full divide-y divide-neutral-200 table-fixed w-full">
                    <thead class="bg-neutral-50 sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-left text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-36 md:w-44">
                                Fecha
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-left text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-48 md:w-64">
                                Proveedor
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-left text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-64 md:w-96">
                                <div class="truncate" title="Concepto">Concepto</div>
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-right text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-32 md:w-40">
                                Monto
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-right text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-48 md:w-64">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 bg-white">
                        @forelse($incomes as $income)
                            <tr class="hover:bg-neutral-50 transition duration-150">
                                <td class="px-4 py-4 md:px-6 md:py-5 text-sm text-neutral-900 whitespace-nowrap">
                                    {{ $income->date->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-5 text-sm text-neutral-900">
                                    <div class="truncate max-w-[180px] md:max-w-[240px]" title="{{ $income->provider->name ?? '—' }}">
                                        {{ $income->provider->name ?? '—' }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-5 text-sm text-neutral-900">
                                    <div class="truncate max-w-[240px] md:max-w-[380px]" title="{{ $income->concept }}">
                                        {{ $income->concept }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-5 text-right text-sm font-medium text-secondary-700 whitespace-nowrap">
                                    ${{ number_format($income->amount, 2) }}
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-5 text-right text-sm font-medium">
                                    <div class="flex flex-wrap justify-end gap-3 md:gap-4">
                                        <a href="{{ route('incomes.show', $income) }}" title="Ver detalles"
                                           class="text-primary-600 hover:text-white hover:bg-primary-600 transition duration-200 p-2 rounded-full"
                                           aria-label="Ver detalles del ingreso">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('incomes.edit', $income) }}" title="Editar ingreso"
                                           class="text-yellow-600 hover:text-white hover:bg-yellow-600 transition duration-200 p-2 rounded-full"
                                           aria-label="Editar ingreso">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('incomes.destroy', $income) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar ingreso"
                                                    onclick="return confirm('¿Realmente deseas eliminar este ingreso?')"
                                                    class="text-accent-600 hover:text-white hover:bg-accent-600 transition duration-200 p-2 rounded-full"
                                                    aria-label="Eliminar ingreso">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 md:py-16 text-center text-neutral-600 text-base md:text-lg">
                                    No se encontraron ingresos
                                    @if(request()->has('start_date') || request()->has('provider_id'))
                                        con los filtros aplicados.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="px-4 py-4 md:px-6 md:py-5 bg-neutral-50 border-t border-neutral-200">
                {{ $incomes->appends(request()->query())->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endsection