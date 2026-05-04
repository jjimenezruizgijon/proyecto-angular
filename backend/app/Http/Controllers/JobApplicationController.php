<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobApplication;

class JobApplicationController extends Controller
{
    public function create()
    {
        return view('empleo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120', // max 5MB
        ]);

        $path = $request->file('cv')->store('cvs', 'public');

        JobApplication::create([
            'user_id' => auth()->id(),
            'message' => $request->message,
            'cv_path' => $path,
        ]);

        return redirect()->route('dashboard')->with('success', 'Tu candidatura ha sido enviada correctamente. ¡Mucha suerte!');
    }

    public function index()
    {
        $applications = JobApplication::with('user')->latest()->get();
        return view('admin.empleo.index', compact('applications'));
    }
}
