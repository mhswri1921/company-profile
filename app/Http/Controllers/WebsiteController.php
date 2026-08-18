<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function home()
    {
        $company = CompanyProfile::first();
        $products = Product::where('status', 'published')->latest()->take(3)->get();
        $articles = Article::where('status', 'published')->latest()->take(3)->get();
        $galleries = Gallery::latest()->take(6)->get();

        return view('website.home', compact('company', 'products', 'articles', 'galleries'));
    }

    public function profile()
    {
        $company = CompanyProfile::first();

        return view('website.profile', compact('company'));
    }

    public function products()
    {
        $company = CompanyProfile::first();
        $products = Product::where('status', 'published')->latest()->paginate(9);

        return view('website.products.index', compact('company', 'products'));
    }

    public function productDetail(Product $product)
    {
        $company = CompanyProfile::first();

        return view('website.products.show', compact('company', 'product'));
    }

    public function articles()
    {
        $company = CompanyProfile::first();
        $articles = Article::where('status', 'published')->latest()->paginate(9);

        return view('website.articles.index', compact('company', 'articles'));
    }

    public function articleDetail(Article $article)
    {
        $company = CompanyProfile::first();

        return view('website.articles.show', compact('company', 'article'));
    }

    public function gallery()
    {
        $company = CompanyProfile::first();
        $galleries = Gallery::latest()->paginate(12);

        return view('website.gallery.index', compact('company', 'galleries'));
    }

    public function contact()
    {
        $company = CompanyProfile::first();

        return view('website.contact', compact('company'));
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }
}