<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            $reservations = \App\Models\Reservation::with('user', 'table')->get();
        } else {
            $reservations = \App\Models\Reservation::where('user_id', $user->id)->with('table')->get();
        }
        return view('reservas.index', compact('reservations'));
    }

    public function create()
    {
        $tables = \App\Models\Table::all();
        return view('reservas.create', compact('tables'));
    }

    public function store(Request $request)
    {
        $rules = [
            'table_id' => 'required|exists:tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|date_format:H:i',
            'guests' => 'required|integer|min:1',
        ];

        if (!auth()->check()) {
            $rules['guest_name'] = 'required|string|max:255';
            $rules['guest_email'] = 'required|email|max:255';
            $rules['guest_phone'] = 'required|string|max:20';
        }

        $data = $request->validate($rules);

        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }

        // Basic check for availability
        $exists = \App\Models\Reservation::where('table_id', $data['table_id'])
            ->where('reservation_date', $data['reservation_date'])
            ->where('reservation_time', $data['reservation_time'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['table_id' => 'La mesa ya está reservada a esa hora.']);
        }

        \App\Models\Reservation::create($data);
        
        if (auth()->check()) {
            return redirect()->route('reservas.index')->with('success', 'Reserva realizada con éxito.');
        } else {
            return redirect()->route('home')->with('success', 'Reserva realizada con éxito. Te esperamos.');
        }
    }
}
