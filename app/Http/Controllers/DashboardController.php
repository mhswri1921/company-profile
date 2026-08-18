<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'totalProducts'   => Product::count(),
            'totalArticles'   => Article::count(),
            'totalGalleries'  => Gallery::count(),
            'totalContacts'   => Contact::count(),
        ]);
    }
}