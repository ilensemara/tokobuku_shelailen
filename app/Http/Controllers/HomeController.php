<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Buku;
use App\Models\KategoriBuku;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalBuku = Buku::count();
        $totalStok = Buku::sum('stok');
        $totalKategori = KategoriBuku::count();
        
        // Count books with stock <= 5
        $lowStockCount = Buku::where('stok', '<=', 5)->count();
        
        // Fetch last 5 recently added books
        $recentBuku = Buku::with('kategori')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        // Fetch categories with their book count for Chart.js
        $kategoriStats = KategoriBuku::withCount('bukus')->get();

        return view('home', compact(
            'totalBuku',
            'totalStok',
            'totalKategori',
            'lowStockCount',
            'recentBuku',
            'kategoriStats'
        ));
    }
}
