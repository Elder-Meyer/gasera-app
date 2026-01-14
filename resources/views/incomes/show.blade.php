@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <h1 class="text-2xl font-bold text-gray-800">Detalle del Ingreso</h1>
            <div class="flex gap-4">
                <a href="{{ route('incomes.edit', $income) }}"
                   class="px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition">
                    Editar
                </a>
                <a href="{{ route('incomes.index') }}"
                   class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-lg transition">
                    Volver a la lista
                </a>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Información del Ingreso</h2>

                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Proveedor</dt>
                        <dd class="mt-1 text-gray-900">{{ $income->provider->name ?? 'No asignado' }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Monto</dt>
                        <dd class="mt-1 text-xl font-bold text-green-700">${{ number_format($income->amount, 2) }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Fecha</dt>
                        <dd class="mt-1 text-gray-900">{{ $income->date->format('d/m/Y') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Concepto</dt>
                        <dd class="mt-1 text-gray-900">{{ $income->concept }}</dd>
                    </div>

                    @if($income->description)
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Descripción</dt>
                            <dd class="mt-1 text-gray-700 whitespace-pre-line">{{ $income->description }}</dd>
                        </div>
                    @endif

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Registrado el</dt>
                        <dd class="mt-1 text-gray-900">{{ $income->created_at->format('d/m/Y H:i') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Última actualización</dt>
                        <dd class="mt-1 text-gray-900">{{ $income->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Botón de eliminar con confirmación -->
            <div class="px-6 py-4 bg-gray-50 border-t">
                <form action="{{ route('incomes.destroy', $income) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('¿Realmente deseas eliminar este ingreso? Esta acción no se puede deshacer.')"
                            class="text-red-600 hover:text-red-800 font-medium">
                        Eliminar este ingreso
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection