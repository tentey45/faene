<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('admin.foods.index', compact('foods'));
    }

    public function create()
    {
        return view('admin.foods.create');
    }

    public function show(Food $food)
    {
        // Redirect to edit page for admin food viewing
        return redirect()->route('admin.foods.edit', $food->id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Ensure the directory exists
            $destinationPath = public_path('uploads/foods');
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            
            $image->move($destinationPath, $imageName);
            $imagePath = 'uploads/foods/' . $imageName;
        }

        Food::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.foods.index')->with('success', 'Food item created successfully!');
    }

    public function edit(Food $food)
    {
        return view('admin.foods.edit', compact('food'));
    }

    public function update(Request $request, Food $food)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'price' => $request->price,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($food->image && File::exists(public_path($food->image))) {
                File::delete(public_path($food->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/foods');
            
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }

            $image->move($destinationPath, $imageName);
            $data['image'] = 'uploads/foods/' . $imageName;
        }

        $food->update($data);

        return redirect()->route('admin.foods.index')->with('success', 'Food item updated successfully!');
    }

    public function destroy(Food $food)
    {
        // Delete image file from storage
        if ($food->image && File::exists(public_path($food->image))) {
            File::delete(public_path($food->image));
        }

        $food->delete();

        return redirect()->route('admin.foods.index')->with('success', 'Food item deleted successfully!');
    }
}
