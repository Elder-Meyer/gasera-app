@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <h1 class="text-2xl font-bold text-gray-800">Gestión de Proveedores</h1>
            <a href="{{ route('providers.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg shadow transition duration-200">
                + Nuevo Proveedor
            </a>
        </div>

        <!-- Formulario de búsqueda -->
        <form method="GET" action="{{ route('providers.index') }}" class="mb-6">
            <div class="flex flex-col sm:flex-row gap-3 max-w-xl">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Buscar por nombre del proveedor..."
                       class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-200">
                    Buscar
                </button>
                @if(request('search'))
                    <a href="{{ route('providers.index') }}"
                       class="text-gray-600 hover:text-gray-800 self-center underline">
                        Limpiar
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabla de proveedores -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nombre
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Creado el
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($providers as $provider)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $provider->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $provider->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('providers.show', $provider) }}"
                                       class="text-indigo-600 hover:text-indigo-900">
                                        Ver
                                    </a>
                                    <a href="{{ route('providers.edit', $provider) }}"
                                       class="text-yellow-600 hover:text-yellow-900">
                                        Editar
                                    </a>
                                    <form action="{{ route('providers.destroy', $provider) }}" method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('¿Realmente deseas eliminar este proveedor?')"
                                                class="text-red-600 hover:text-red-900">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                                No se encontraron proveedores
                                @if(request('search'))
                                    que coincidan con la búsqueda.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-6">
            {{ $providers->appends(request()->query())->links() }}
        </div>
    </div>
@endsection