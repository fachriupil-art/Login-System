<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data statistik dasar
        $total_categories = Category::count();
        $total_products = Product::count();
        
        // 2. Ambil total user (pelanggan)
        $total_users = User::count(); 
        
        // 3. Ambil produk yang stoknya 5 kebawah
        $low_stock_count = Product::where('stock', '<=', 5)->count();
        
        // 4. Ambil 5 produk terbaru
        $recent_products = Product::with('category')->latest()->take(5)->get();

        // 5. Data untuk Grafik Pendapatan 7 Hari Terakhir (Real Data)
        $days = [];
        $income = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days[] = $date->translatedFormat('D'); // Format: Sen, Sel, etc.

            // Ambil total harga dari order yang sudah berstatus 'diproses', 'dikirim', atau 'selesai'
            // Atau cukup yang status pembayarannya lunas jika ada pengecekan spesifik
            $total = Order::whereDate('created_at', $date->toDateString())
                ->whereIn('status', ['diproses', 'dikirim', 'selesai', 'lunas'])
                ->sum('total_harga');

            $income[] = (int) $total;
        }

        $chart_labels = $days;
        $chart_data = $income;

        return view('layout.dashboard', compact(
            'total_categories', 
            'total_products', 
            'total_users', 
            'low_stock_count', 
            'recent_products',
            'chart_labels',
            'chart_data'
        ));
    }
}