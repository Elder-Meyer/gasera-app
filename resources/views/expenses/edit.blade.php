@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-4 md:py-8 max-w-2xl lg:max-w-3xl">
        <!-- Encabezado -->
        <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900 mb-5 md:mb-8">
            Editar Gasto
        </h1>

        <!-- Formulario - Tarjeta elevada -->
        <div class="bg-white rounded-xl shadow-md border border-neutral-200 overflow-hidden">
            <div class="p-6 md:p-8">
                <form method="POST" action="{{ route('expenses.update', $expense) }}" class="space-y-6 md:space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                        <!-- Proveedor -->
                        <div>
                            <label for="provider_id" class="block text-sm font-medium text-neutral-700 mb-2">
                                Proveedor <span class="text-accent-600">*</span>
                            </label>
                            <select name="provider_id" id="provider_id" required
                                    class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500 transition duration-200 @error('provider_id') border-accent-500 @enderror">
                                <option value="">Selecciona un proveedor</option>
                                @foreach($providers as $provider)
                                    <option value="{{ $provider->id }}" {{ old('provider_id', $expense->provider_id) == $provider->id ? 'selected' : '' }}>
                                        {{ $provider->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('provider_id')
                                <p class="mt-2 text-sm text-accent-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Monto -->
                        <div>
                            <label for="amount" class="block text-sm font-medium text-neutral-700 mb-2">
                                Monto (MXN) <span class="text-accent-600">*</span>
                            </label>
                            <input type="number" name="amount" id="amount" step="0.01" min="0.01" required
                                   value="{{ old('amount', $expense->amount) }}"
                                   class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500 transition duration-200 @error('amount') border-accent-500 @enderror"
                                   placeholder="Ej: 1250.50">
                            @error('amount')
                                <p class="mt-2 text-sm text-accent-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha -->
                        <div>
                            <label for="date" class="block text-sm font-medium text-neutral-700 mb-2">
                                Fecha <span class="text-accent-600">*</span>
                            </label>
                            <input type="date" name="date" id="date" required
                                   value="{{ old('date', $expense->date->format('Y-m-d')) }}"
                                   class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500 transition duration-200 @error('date') border-accent-500 @enderror">
                            @error('date')
                                <p class="mt-2 text-sm text-accent-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Concepto -->
                        <div class="md:col-span-2">
                            <label for="concept" class="block text-sm font-medium text-neutral-700 mb-2">
                                Concepto <span class="text-accent-600">*</span>
                            </label>
                            <input type="text" name="concept" id="concept" required
                                   value="{{ old('concept', $expense->concept) }}"
                                   class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500 transition duration-200 @error('concept') border-accent-500 @enderror"
                                   placeholder="Ej: Compra de cilindros vacíos">
                            @error('concept')
                                <p class="mt-2 text-sm text-accent-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-neutral-700 mb-2">
                                Descripción (opcional)
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500 transition duration-200 @error('description') border-accent-500 @enderror"
                                      placeholder="Detalles adicionales del gasto...">{{ old('description', $expense->description ?? '') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-accent-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex flex-col sm:flex-row justify-end gap-4 mt-8 md:mt-10">
                        <a href="{{ route('expenses.index') }}"
                           class="px-6 py-3 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 font-medium rounded-lg transition duration-200 text-center">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-3 bg-accent-600 hover:bg-accent-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-accent-500 focus:ring-offset-2 transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Actualizar Gasto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection