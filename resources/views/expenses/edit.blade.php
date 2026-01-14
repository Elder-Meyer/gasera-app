@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Editar Gasto</h1>

        <form method="POST" action="{{ route('expenses.update', $expense) }}" class="bg-white shadow rounded-lg p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="provider_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Proveedor <span class="text-red-500">*</span>
                    </label>
                    <select name="provider_id" id="provider_id" required class="w-full border rounded-lg px-4 py-2">
                        <option value="">Selecciona un proveedor</option>
                        @foreach($providers as $provider)
                            <option value="{{ $provider->id }}" {{ old('provider_id', $expense->provider_id) == $provider->id ? 'selected' : '' }}>
                                {{ $provider->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('provider_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">
                        Monto (MXN) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="amount" id="amount" step="0.01" min="0.01" required
                           value="{{ old('amount', $expense->amount) }}"
                           class="w-full border rounded-lg px-4 py-2 @error('amount') border-red-500 @enderror">
                    @error('amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-1">
                        Fecha <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date" id="date" required
                           value="{{ old('date', $expense->date->format('Y-m-d')) }}"
                           class="w-full border rounded-lg px-4 py-2 @error('date') border-red-500 @enderror">
                    @error('date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="concept" class="block text-sm font-medium text-gray-700 mb-1">
                        Concepto <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="concept" id="concept" required
                           value="{{ old('concept', $expense->concept) }}"
                           class="w-full border rounded-lg px-4 py-2 @error('concept') border-red-500 @enderror">
                    @error('concept') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full border rounded-lg px-4 py-2 @error('description') border-red-500 @enderror">{{ old('description', $expense->description ?? '') }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-4">
                <a href="{{ route('expenses.index') }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 rounded-lg transition">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                    Actualizar Gasto
                </button>
            </div>
        </form>
    </div>
@endsection