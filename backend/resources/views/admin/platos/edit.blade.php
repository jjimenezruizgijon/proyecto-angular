<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-800 leading-tight">
            {{ __('Editar Plato') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-serif">

                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('platos.update', $plato) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Nombre</label>
                            <input type="text" name="name" value="{{ $plato->name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Descripción</label>
                            <textarea name="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ $plato->description }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Categoría</label>
                            <select name="category_id" id="category_select" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" data-name="{{ $category->name }}" {{ $plato->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4 grid grid-cols-3 gap-4">
                            <div id="container_tapa">
                                <label id="label_tapa" class="block text-sm font-medium text-gray-700">Precio Tapa (€)</label>
                                <input type="number" step="0.01" name="price_tapa" value="{{ $plato->price_tapa }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label id="label_media" class="block text-sm font-medium text-gray-700">Precio Media (€)</label>
                                <input type="number" step="0.01" name="price_media" value="{{ $plato->price_media }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label id="label_plato" class="block text-sm font-medium text-gray-700">Precio Plato (€)</label>
                                <input type="number" step="0.01" name="price_plato" value="{{ $plato->price_plato }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">URL Imagen (Opcional)</label>
                            <input type="url" name="image" value="{{ $plato->image }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const select = document.getElementById('category_select');
                                const containerTapa = document.getElementById('container_tapa');
                                const labelMedia = document.getElementById('label_media');
                                const labelPlato = document.getElementById('label_plato');

                                function updateLabels() {
                                    const option = select.options[select.selectedIndex];
                                    const catName = option.getAttribute('data-name');
                                    
                                    if (catName === 'Pizza') {
                                        containerTapa.style.display = 'none';
                                        labelMedia.textContent = 'Precio Masa Fina (€)';
                                        labelPlato.textContent = 'Precio Napolitana (€)';
                                    } else {
                                        containerTapa.style.display = 'block';
                                        labelMedia.textContent = 'Precio Media (€)';
                                        labelPlato.textContent = 'Precio Plato (€)';
                                    }
                                }

                                select.addEventListener('change', updateLabels);
                                updateLabels();
                            });
                        </script>

                        <div class="mt-6">
                            <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2 px-4 rounded transition">
                                Actualizar Plato
                            </button>
                            <a href="{{ route('platos.index') }}" class="ml-4 text-gray-600 hover:text-gray-800">Cancelar</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
