@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-4 md:py-8 max-w-3xl lg:max-w-4xl">
        <!-- Encabezado con título y acciones -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 md:mb-10 gap-4 md:gap-6">
            <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900">
                Detalle del Gasto
            </h1>
            <div class="flex flex-wrap gap-3 md:gap-4">
                <a href="{{ route('expenses.edit', $expense) }}"
                   class="inline-flex items-center px-5 py-2.5 md:px-6 md:py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Editar
                </a>

                <a href="{{ route('expenses.index') }}"
                   class="inline-flex items-center px-5 py-2.5 md:px-6 md:py-3 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 font-medium rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-neutral-500 focus:ring-offset-2 transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Volver a la lista
                </a>
            </div>
        </div>

        <!-- Tarjeta de detalle -->
        <div class="bg-white rounded-xl shadow-md border border-neutral-200 overflow-hidden">
            <div class="p-6 md:p-8">
                <h2 class="text-xl md:text-2xl font-semibold text-neutral-900 mb-6 md:mb-8">
                    Información del Gasto
                </h2>

                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    <div>
                        <dt class="text-sm font-medium text-neutral-600 mb-1">Proveedor</dt>
                        <dd class="text-base font-medium text-neutral-900">
                            {{ $expense->provider->name ?? 'No asignado' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-600 mb-1">Monto</dt>
                        <dd class="text-2xl md:text-3xl font-bold text-accent-600">
                            ${{ number_format($expense->amount, 2) }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-600 mb-1">Fecha</dt>
                        <dd class="text-base font-medium text-neutral-900">
                            {{ $expense->date->format('d/m/Y') }}
                        </dd>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="text-sm font-medium text-neutral-600 mb-1">Concepto</dt>
                        <dd class="text-base font-medium text-neutral-900 break-words">
                            {{ $expense->concept }}
                        </dd>
                    </div>

                    @if($expense->description)
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-sm font-medium text-neutral-600 mb-1">Descripción</dt>
                            <dd class="text-base text-neutral-800 whitespace-pre-line">
                                {{ $expense->description }}
                            </dd>
                        </div>
                    @endif

                    <div>
                        <dt class="text-sm font-medium text-neutral-600 mb-1">Registrado el</dt>
                        <dd class="text-base text-neutral-900">
                            {{ $expense->created_at->format('d/m/Y H:i') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-neutral-600 mb-1">Última actualización</dt>
                        <dd class="text-base text-neutral-900">
                            {{ $expense->updated_at->format('d/m/Y H:i') }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Acciones inferiores -->
            <div class="px-6 py-5 md:px-8 md:py-6 bg-neutral-50 border-t border-neutral-200 flex flex-col sm:flex-row gap-4 justify-end">
                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('¿Realmente deseas eliminar este gasto? Esta acción no se puede deshacer.')"
                            class="flex items-center justify-center px-6 py-3 bg-accent-600 hover:bg-accent-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-accent-500 focus:ring-offset-2 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection