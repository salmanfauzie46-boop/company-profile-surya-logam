<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totals' => [
                'Artikel' => Article::count(),
                'Produk' => Product::count(),
                'Galeri' => Gallery::count(),
                'Profil Perusahaan' => CompanyProfile::count(),
            ],
            'latest' => Article::latest()->take(5)->get(),
        ]);
    }
}
