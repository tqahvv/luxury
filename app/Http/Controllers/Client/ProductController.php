<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('firstImage')->where('status', 'in_stock')->paginate(12);
        return view('client.pages.product_grid', compact('categories', 'products'));
    }

    public function grid(Request $request)
    {
        $categories = Category::withCount('products')->get();

        $query = Product::with('firstImage')->where('status', 'in_stock');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->paginate(12);

        return view('client.pages.product_grid', compact('categories', 'products'));
    }


    public function detail($slug)
    {
        $product = Product::with(['category', 'images'])->where('slug', $slug)->firstOrFail();
        // dd($products);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)->limit(6)->get();

        return view('client.pages.product_detail', compact('product', 'relatedProducts'));
    }
}
