@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Crear Nuevo Proveedor</h1>

        <form method="POST" action="{{ route('providers.store') }}" class="bg-white shadow rounded-lg p-6">
            @csrf

            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Nombre del Proveedor <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('providers.index') }}"
                   class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-lg transition">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                    Guardar Proveedor
                </button>
            </div>
        </form>
    </div>
@endsection