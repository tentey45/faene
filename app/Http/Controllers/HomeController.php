<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        // Fetch latest 6 foods for the home page featured section
        $foods = Food::latest()->take(6)->get();

        // Get unique categories for filtering
        $categories = Food::select('category')->distinct()->pluck('category');

        return view('home', compact('foods', 'categories'));
    }

    public function menu()
    {
        // Fetch ALL foods from database, ordered by latest
        $foods = Food::latest()->get();
        $categories = Food::select('category')->distinct()->pluck('category');
        return view('menu', compact('foods', 'categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
