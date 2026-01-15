@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-4 md:py-8 max-w-3xl">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-neutral-900">
                Proveedor: {{ $provider->name }}
            </h1>
            <a href="{{ route('providers.index') }}"
               class="text-primary-600 hover:text-primary-800 font-medium transition duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver a la lista
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-neutral-200 overflow-hidden">
            <div class="p-6 md:p-8">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-neutral-600">Nombre</dt>
                        <dd class="mt-1 text-base font-medium text-neutral-900">{{ $provider->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-neutral-600">Creado el</dt>
                        <dd class="mt-1 text-base text-neutral-900">{{ $provider->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-neutral-600">Última actualización</dt>
                        <dd class="mt-1 text-base text-neutral-900">{{ $provider->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="px-6 py-5 md:px-8 md:py-6 bg-neutral-50 border-t border-neutral-200 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('providers.edit', $provider) }}"
                   class="flex-1 sm:flex-none px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition duration-200 text-center">
                    Editar
                </a>
                <form action="{{ route('providers.destroy', $provider) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('¿Realmente deseas eliminar este proveedor? Esta acción no se puede deshacer.')"
                            class="flex-1 sm:flex-none px-6 py-3 bg-accent-600 hover:bg-accent-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-accent-500 focus:ring-offset-2 transition duration-200">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection