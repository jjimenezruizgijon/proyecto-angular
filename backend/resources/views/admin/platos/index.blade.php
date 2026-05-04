<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-800 leading-tight">
            {{ __('Gestión de Platos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-serif">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-4">
                        <a href="{{ route('platos.create') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2 px-4 rounded transition">Añadir Plato</a>
                    </div>

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="border-b py-2 font-bold">Nombre</th>
                                <th class="border-b py-2 font-bold">Categoría</th>
                                <th class="border-b py-2 font-bold">Precios</th>
                                <th class="border-b py-2 font-bold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dishes as $dish)
                            <tr>
                                <td class="border-b py-2 flex items-center">
                                    @if($dish->image)
                                        <img src="{{ $dish->image }}" alt="{{ $dish->name }}" class="w-10 h-10 object-cover rounded mr-3">
                                    @endif
                                    {{ $dish->name }}
                                </td>
                                <td class="border-b py-2">{{ $dish->category->name }}</td>
                                <td class="border-b py-2 text-sm">
                                    @if($dish->price_tapa) T: €{{ number_format($dish->price_tapa, 2) }} <br> @endif
                                    @if($dish->price_media) M: €{{ number_format($dish->price_media, 2) }} <br> @endif
                                    @if($dish->price_plato) P: €{{ number_format($dish->price_plato, 2) }} @endif
                                </td>
                                <td class="border-b py-2 flex space-x-2">
                                    <a href="{{ route('platos.edit', $dish) }}" class="text-blue-600 hover:text-blue-800 font-bold">Editar</a>
                                    <form action="{{ route('platos.destroy', $dish) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este plato?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-bold">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            @if($dishes->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">No hay platos en la carta.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
