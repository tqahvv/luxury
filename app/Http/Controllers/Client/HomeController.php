<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category', 'firstImage')->latest()->take(12)->get();
        $posts = Post::latest()->take(3)->get();
        $newProducts = Product::with('category', 'firstImage')->latest()->take(4)->get();
        return view('client.pages.home', compact('categories', 'products', 'posts', 'newProducts'));
    }
}
