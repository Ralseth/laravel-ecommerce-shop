<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)->with('category')->firstOrFail();
        $categories = Category::orderBy('name')->get();

        return view('products.show', compact('product', 'categories'));
    }
}


