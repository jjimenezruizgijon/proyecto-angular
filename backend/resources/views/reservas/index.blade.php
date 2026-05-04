<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-800 leading-tight">
            {{ __('Reservas') }}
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
                        <a href="{{ route('reservas.create') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2 px-4 rounded transition">Nueva Reserva</a>
                    </div>

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                @if(auth()->user()->role === 'admin')
                                    <th class="border-b py-2 font-bold">Cliente</th>
                                @endif
                                <th class="border-b py-2 font-bold">Mesa</th>
                                <th class="border-b py-2 font-bold">Fecha</th>
                                <th class="border-b py-2 font-bold">Hora</th>
                                <th class="border-b py-2 font-bold">Personas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $reserva)
                            <tr>
                                @if(auth()->user()->role === 'admin')
                                    <td class="border-b py-2">
                                        {{ $reserva->user ? $reserva->user->name : $reserva->guest_name . ' (Invitado)' }}
                                    </td>
                                @endif
                                <td class="border-b py-2">Mesa {{ $reserva->table->number }}</td>
                                <td class="border-b py-2">{{ $reserva->reservation_date }}</td>
                                <td class="border-b py-2">{{ $reserva->reservation_time }}</td>
                                <td class="border-b py-2">{{ $reserva->guests }}</td>
                            </tr>
                            @endforeach
                            @if($reservations->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-gray-500">No hay reservas registradas.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
