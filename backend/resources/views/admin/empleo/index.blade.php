<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-800 leading-tight">
            {{ __('Candidaturas Recibidas (Trabaja con Nosotros)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-serif">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="border-b py-2 font-bold w-1/6">Fecha</th>
                                <th class="border-b py-2 font-bold w-1/6">Usuario</th>
                                <th class="border-b py-2 font-bold w-3/6">Mensaje</th>
                                <th class="border-b py-2 font-bold w-1/6 text-center">Curriculum (CV)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $app)
                            <tr>
                                <td class="border-b py-2 align-top">{{ $app->created_at->format('d/m/Y H:i') }}</td>
                                <td class="border-b py-2 align-top">
                                    <span class="font-semibold">{{ $app->user->name }}</span><br>
                                    <span class="text-xs text-gray-500">{{ $app->user->email }}</span>
                                </td>
                                <td class="border-b py-2 align-top text-sm text-gray-600">{{ $app->message }}</td>
                                <td class="border-b py-2 align-top text-center">
                                    <a href="{{ asset('storage/' . $app->cv_path) }}" target="_blank" class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded text-sm hover:bg-blue-200 transition">
                                        Ver Documento
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            @if($applications->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">No hay candidaturas registradas todavía.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
