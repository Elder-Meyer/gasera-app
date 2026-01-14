@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Proveedor: {{ $provider->name }}</h1>
            <a href="{{ route('providers.index') }}" class="text-blue-600 hover:underline">← Volver a la lista</a>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nombre</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $provider->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Creado el</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $provider->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Última actualización</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $provider->updated_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('providers.edit', $provider) }}"
               class="px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition">
                Editar
            </a>
            <form action="{{ route('providers.destroy', $provider) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('¿Realmente deseas eliminar este proveedor?')"
                        class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
@endsection