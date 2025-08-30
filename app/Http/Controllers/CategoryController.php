<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category')->latest()->paginate(6);

        return view('categories.index', compact('categories', 'products'));
    }

    public function show(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $categories = Category::orderBy('name')->get();
        $products = $category->products()->with('category')->latest()->paginate(6);

        return view('categories.show', compact('category', 'categories', 'products'));
    }
}


