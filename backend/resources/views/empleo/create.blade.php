<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-800 leading-tight">
            {{ __('Trabaja con Nosotros') }}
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

                    <p class="mb-6 text-gray-600">
                        ¿Te apasiona la hostelería y la cocina italiana? Envíanos tu información y tu Curriculum Vitae (CV) para formar parte de nuestro equipo.
                    </p>

                    <form action="{{ route('empleo.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Mensaje de Presentación</label>
                            <textarea name="message" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required placeholder="Háblanos un poco sobre ti y por qué quieres unirte a La Trattoria Elegante..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Curriculum Vitae (PDF, DOC, DOCX - Máx 5MB)</label>
                            <input type="file" name="cv" accept=".pdf,.doc,.docx" class="mt-1 block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-emerald-50 file:text-emerald-700
                                hover:file:bg-emerald-100" required>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2 px-4 rounded transition">
                                Enviar Candidatura
                            </button>
                            <a href="{{ route('dashboard') }}" class="ml-4 text-gray-600 hover:text-gray-800">Volver al Panel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
