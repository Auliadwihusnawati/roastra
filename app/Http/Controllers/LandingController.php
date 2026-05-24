<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_available', true)
            ->latest()
            ->take(8)
            ->get();

        $categories = [
            'espresso' => ['label' => 'Espresso', 'desc' => 'Racikan espresso klasik hingga modern dengan biji kopi single origin pilihan.'],
            'manual_brew' => ['label' => 'Manual Brew', 'desc' => 'Seduhan manual pour over & french press dari biji kopi nusantara terbaik.'],
            'milk_based' => ['label' => 'Milk Based', 'desc' => 'Perpaduan sempurna espresso dan susu segar untuk cita rasa yang lembut.'],
            'non_coffee' => ['label' => 'Non Coffee', 'desc' => 'Pilihan minuman non-kopi untuk menemani orang terdekatmu.'],
        ];

        return view('landing', compact('featuredProducts', 'categories'));
    }
}
