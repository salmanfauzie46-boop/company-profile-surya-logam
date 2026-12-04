<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    public function __construct()
    {
        // Data profil dipakai di semua halaman (header dan footer)
        View::share('company', CompanyProfile::firstOrFail());
    }

    public function home()
    {
        return view('pages.home', [
            'products' => Product::orderBy('id')->get(),
            'articles' => Article::latest()->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function products()
    {
        return view('pages.products', ['products' => Product::orderBy('id')->get()]);
    }

    public function product(Product $product)
    {
        return view('pages.product', ['product' => $product]);
    }

    public function articles()
    {
        return view('pages.articles', ['articles' => Article::latest()->paginate(9)]);
    }

    public function article(Article $article)
    {
        return view('pages.article', ['article' => $article]);
    }

    public function gallery()
    {
        return view('pages.gallery', ['galleries' => Gallery::orderBy('id')->get()]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
