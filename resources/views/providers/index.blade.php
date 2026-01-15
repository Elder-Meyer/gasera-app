@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-4 md:py-8 max-w-7xl">
        <!-- Encabezado con título y botón nuevo -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-5 md:mb-8 gap-4">
            <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900">
                Gestión de Proveedores
            </h1>
            <a href="{{ route('providers.create') }}"
               class="inline-flex items-center bg-secondary-600 hover:bg-secondary-700 text-white font-medium px-5 py-2.5 md:px-6 md:py-3 rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:ring-offset-2 transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nuevo Proveedor
            </a>
        </div>

        <!-- Formulario de búsqueda - Estilizado como tarjeta -->
        <div class="bg-white rounded-xl shadow-md border border-neutral-200 overflow-hidden mb-6 md:mb-10">
            <div class="p-5 md:p-6">
                <form method="GET" action="{{ route('providers.index') }}" class="flex flex-col sm:flex-row gap-3 md:gap-4">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Buscar por nombre del proveedor..."
                           class="flex-1 border border-neutral-300 rounded-lg px-4 py-3 text-neutral-900 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200">
                    <div class="flex gap-3">
                        <button type="submit"
                                class="flex-1 sm:flex-none bg-primary-600 hover:bg-primary-700 text-white font-medium px-6 py-3 rounded-lg shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition duration-200">
                            Buscar
                        </button>
                        @if(request('search'))
                            <a href="{{ route('providers.index') }}"
                               class="inline-flex items-center justify-center px-6 py-3 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 font-medium rounded-lg transition duration-200">
                                Limpiar
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de proveedores -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 table-fixed w-full">
                    <thead class="bg-neutral-50 sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="px-4 py-4 md:px-6 md:py-5 text-left text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-64 md:w-96">
                                <div class="truncate" title="Nombre">Nombre</div>
                            </th>
                            <th class="px-4 py-4 md:px-6 md:py-5 text-left text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-40 md:w-48">
                                Creado el
                            </th>
                            <th class="px-4 py-4 md:px-6 md:py-5 text-right text-xs md:text-sm font-semibold text-neutral-700 uppercase tracking-wider w-48 md:w-64">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 bg-white">
                        @forelse($providers as $provider)
                            <tr class="hover:bg-neutral-50 transition duration-150">
                                <td class="px-4 py-4 md:px-6 md:py-5 text-sm font-medium text-neutral-900">
                                    <div class="truncate max-w-[220px] md:max-w-[340px]" title="{{ $provider->name }}">
                                        {{ $provider->name }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-5 text-sm text-neutral-600 whitespace-nowrap">
                                    {{ $provider->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-5 text-right text-sm font-medium">
                                    <div class="flex flex-wrap justify-end gap-3 md:gap-4">
                                        <a href="{{ route('providers.show', $provider) }}" title="Ver detalles"
                                           class="text-primary-600 hover:text-white hover:bg-primary-600 transition duration-200 p-2 rounded-full"
                                           aria-label="Ver detalles del proveedor">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>

                                        </a>
                                        <a href="{{ route('providers.edit', $provider) }}" title="Editar proveedor"
                                           class="text-yellow-600 hover:text-white hover:bg-yellow-600 transition duration-200 p-2 rounded-full"
                                           aria-label="Editar proveedor">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('providers.destroy', $provider) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Eliminar proveedor"
                                                    onclick="return confirm('¿Realmente deseas eliminar este proveedor? Esta acción no se puede deshacer.')"
                                                    class="text-accent-600 hover:text-white hover:bg-accent-600 transition duration-200 p-2 rounded-full"
                                                    aria-label="Eliminar proveedor">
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
                                <td colspan="3" class="px-6 py-12 md:py-16 text-center text-neutral-600 text-base md:text-lg">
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

            <!-- Paginación - Estilizada -->
            <div class="px-4 py-4 md:px-6 md:py-5 bg-neutral-50 border-t border-neutral-200">
                {{ $providers->appends(request()->query())->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endsection