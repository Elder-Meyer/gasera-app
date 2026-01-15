@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-4 md:py-8 max-w-2xl">
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-neutral-900 mb-5 md:mb-8">
            Editar Proveedor
        </h1>

        <div class="bg-white rounded-xl shadow-md border border-neutral-200 overflow-hidden">
            <div class="p-6 md:p-8">
                <form method="POST" action="{{ route('providers.update', $provider) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">
                            Nombre del Proveedor <span class="text-accent-600">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $provider->name) }}"
                               required
                               class="w-full border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200 @error('name') /*border-accent-500*/ @enderror"
                               placeholder="Ej: Gas LP México">
                        @error('name')
                            <p class="mt-2 text-sm text-accent-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row justify-end gap-4 mt-8">
                        <a href="{{ route('providers.index') }}"
                           class="px-6 py-3 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 font-medium rounded-lg transition duration-200 text-center">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition duration-200">
                            Actualizar Proveedor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection