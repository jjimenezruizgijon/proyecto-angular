<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Dish::with('category')->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price_tapa' => 'nullable|numeric|min:0',
            'price_media' => 'nullable|numeric|min:0',
            'price_plato' => 'nullable|numeric|min:0',
            'image' => 'nullable|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $dish = Dish::create($validated);
        return response()->json($dish->load('category'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Dish $dish)
    {
        return response()->json($dish->load('category'), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dish $dish)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price_tapa' => 'nullable|numeric|min:0',
            'price_media' => 'nullable|numeric|min:0',
            'price_plato' => 'nullable|numeric|min:0',
            'image' => 'nullable|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $dish->update($validated);
        return response()->json($dish->load('category'), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dish $dish)
    {
        $dish->delete();
        return response()->json(['message' => 'Dish deleted successfully'], 200);
    }
}
