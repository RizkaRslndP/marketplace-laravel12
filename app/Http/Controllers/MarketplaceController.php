<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::where('featured', true)->latest()->take(3)->get();
        $products = Product::latest()->take(6)->get();

        return view('marketplace.index', compact('featuredProducts', 'products'));
    }

    public function products(): View
    {
        $products = Product::latest()->paginate(8);

        return view('marketplace.index', compact('products'));
    }

    public function show(Product $product): View
    {
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('marketplace.show', compact('product', 'relatedProducts'));
    }
}
