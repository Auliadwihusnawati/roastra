<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_available', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->paginate(12)->appends($request->query());
        $categories = [
            'espresso' => 'Espresso',
            'manual_brew' => 'Manual Brew',
            'milk_based' => 'Milk Based',
            'non_coffee' => 'Non Coffee',
        ];

        return view('menu.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        return view('menu.show', compact('product'));
    }
}
