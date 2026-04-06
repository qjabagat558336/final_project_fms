<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all(); // or paginate()
        return view('user.food', compact('foods'));
    }

    public function create() {
        return view('foods.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer',
            'price' => 'nullable|numeric'
        ]);
        Food::create($request->all());
        return redirect()->route('foods.index')->with('success','Food added successfully!');
    }

    public function edit(Food $food) {
        return view('foods.edit', compact('food'));
    }

    public function update(Request $request, Food $food) {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer',
            'price' => 'nullable|numeric'
        ]);
        $food->update($request->all());
        return redirect()->route('foods.index')->with('success','Food updated successfully!');
    }

    public function destroy(Food $food) {
        $food->delete();
        return redirect()->route('foods.index')->with('success','Food deleted successfully!');
    }

    public function userIndex()
    {
        $foods = Food::all(); // or paginate()
        return view('user.food', compact('foods'));
    }

}
