<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DishSuggestion;
use App\Models\Category;

class SuggestionController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('sugerencias.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $data['user_id'] = auth()->id();

        DishSuggestion::create($data);

        return redirect()->route('dashboard')->with('success', 'Sugerencia enviada correctamente. ¡Gracias!');
    }

    public function index()
    {
        $suggestions = DishSuggestion::with(['user', 'category'])->latest()->get();
        return view('admin.sugerencias.index', compact('suggestions'));
    }
}
