<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DishController extends Controller
{
    public function menu()
    {
        $categories = \App\Models\Category::with('dishes')->get()->sortBy(function($cat) {
            if ($cat->name == 'Postres') return 99;
            if ($cat->name == 'Bebidas') return 98;
            return $cat->id;
        });
        return view('menu', compact('categories'));
    }

    public function index()
    {
        $dishes = \App\Models\Dish::with('category')->get();
        return view('admin.platos.index', compact('dishes'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.platos.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_tapa' => 'nullable|numeric',
            'price_media' => 'nullable|numeric',
            'price_plato' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|string'
        ]);
        \App\Models\Dish::create($data);
        return redirect()->route('platos.index')->with('success', 'Plato creado.');
    }

    public function edit(\App\Models\Dish $plato)
    {
        $categories = \App\Models\Category::all();
        return view('admin.platos.edit', compact('plato', 'categories'));
    }

    public function update(Request $request, \App\Models\Dish $plato)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_tapa' => 'nullable|numeric',
            'price_media' => 'nullable|numeric',
            'price_plato' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|string'
        ]);
        $plato->update($data);
        return redirect()->route('platos.index')->with('success', 'Plato actualizado.');
    }

    public function destroy(\App\Models\Dish $plato)
    {
        $plato->delete();
        return redirect()->route('platos.index')->with('success', 'Plato eliminado.');
    }
}
