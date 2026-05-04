<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-4 text-lg">¡Bienvenido a tu panel de control, {{ auth()->user()->name }}!</p>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                        @if(auth()->user()->role === 'admin')
                            <!-- Card Resumen Reservas -->
                            <div class="border rounded-lg p-6 bg-emerald-50 text-center">
                                <h3 class="font-bold text-xl mb-2 text-emerald-800">Reservas Totales</h3>
                                <p class="text-4xl font-black text-emerald-600 mb-4">{{ $reservationsCount }}</p>
                                <a href="{{ route('reservas.index') }}" class="inline-block bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2 px-4 rounded transition">Ver Reservas</a>
                            </div>

                            <!-- Card Resumen Sugerencias -->
                            <div class="border rounded-lg p-6 bg-blue-50 text-center">
                                <h3 class="font-bold text-xl mb-2 text-blue-800">Sugerencias Recibidas</h3>
                                <p class="text-4xl font-black text-blue-600 mb-4">{{ $suggestionsCount }}</p>
                                <a href="{{ route('sugerencias.index') }}" class="inline-block bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded transition">Ver Sugerencias</a>
                            </div>

                            <!-- Card Resumen Empleo -->
                            <div class="border rounded-lg p-6 bg-orange-50 text-center">
                                <h3 class="font-bold text-xl mb-2 text-orange-800">Candidaturas (CVs)</h3>
                                <p class="text-4xl font-black text-orange-600 mb-4">{{ $jobsCount }}</p>
                                <a href="{{ route('empleo.index') }}" class="inline-block bg-orange-700 hover:bg-orange-800 text-white font-bold py-2 px-4 rounded transition">Ver Candidaturas</a>
                            </div>
                        @else
                            <!-- Card Reservas -->
                            <div class="border rounded-lg p-6 bg-emerald-50">
                                <h3 class="font-bold text-xl mb-2 text-emerald-800">Mis Reservas</h3>
                                <p class="text-gray-600 mb-4">Gestiona y visualiza tus reservas de mesa en nuestro restaurante.</p>
                                <a href="{{ route('reservas.index') }}" class="inline-block bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2 px-4 rounded transition">Ver Reservas</a>
                            </div>

                            <!-- Card Sugerencias -->
                            <div class="border rounded-lg p-6 bg-blue-50">
                                <h3 class="font-bold text-xl mb-2 text-blue-800">Sugerir un Plato</h3>
                                <p class="text-gray-600 mb-4">¿Tienes una receta italiana que te gustaría ver en nuestra carta?</p>
                                <a href="{{ route('sugerencias.create') }}" class="inline-block bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded transition">Enviar Sugerencia</a>
                            </div>

                            <!-- Card Empleo -->
                            <div class="border rounded-lg p-6 bg-orange-50">
                                <h3 class="font-bold text-xl mb-2 text-orange-800">Trabaja con Nosotros</h3>
                                <p class="text-gray-600 mb-4">Únete a nuestro equipo. Envíanos tu información y tu CV.</p>
                                <a href="{{ route('empleo.create') }}" class="inline-block bg-orange-700 hover:bg-orange-800 text-white font-bold py-2 px-4 rounded transition">Postularse</a>
                            </div>
                        @endif
                    </div>
                </div>
        </div>
    </div>
</x-app-layout>
