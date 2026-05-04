<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-800 leading-tight">
            {{ __('Sugerencias de Platos Recibidas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-serif">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="border-b py-2 font-bold">Fecha</th>
                                <th class="border-b py-2 font-bold">Usuario</th>
                                <th class="border-b py-2 font-bold">Categoría</th>
                                <th class="border-b py-2 font-bold">Plato Sugerido</th>
                                <th class="border-b py-2 font-bold">Descripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suggestions as $sug)
                            <tr>
                                <td class="border-b py-2">{{ $sug->created_at->format('d/m/Y H:i') }}</td>
                                <td class="border-b py-2">{{ $sug->user->name }}</td>
                                <td class="border-b py-2">{{ $sug->category->name }}</td>
                                <td class="border-b py-2 font-semibold">{{ $sug->name }}</td>
                                <td class="border-b py-2 text-sm text-gray-600">{{ $sug->description }}</td>
                            </tr>
                            @endforeach
                            @if($suggestions->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-gray-500">No hay sugerencias registradas todavía.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
