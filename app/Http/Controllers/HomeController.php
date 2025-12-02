<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request; // <- PERBAIKI INI
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::featured()->instock()->take(8)->get();
        $newProducts = Product::instock()->latest()->take(8)->get();
        $categories = Category::all();
        
        return view('home', compact('featuredProducts', 'newProducts', 'categories'));
    }
}