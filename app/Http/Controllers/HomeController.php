<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Jasa;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'reviews'])->get();
        $categories = Category::all();
        
        // Statistik Rating JASA SECARA DINAMIS
        $jasa_avg_rating = round(Jasa::whereNotNull('rating')->avg('rating'), 1) ?: '5.0';
        $jasa_total_reviews = Jasa::whereNotNull('rating')->count();
        
        // Ambil testimoni terbaru untuk ditampilkan di depan
        $jasa_testimonials = Jasa::whereNotNull('rating')
                                  ->where('rating', '>=', 4)
                                  ->latest()
                                  ->take(3)
                                  ->get();

        return view('index', compact('products', 'categories', 'jasa_avg_rating', 'jasa_total_reviews', 'jasa_testimonials'));
    }
}