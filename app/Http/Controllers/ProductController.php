<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $categories = Category::all();
        
        if ($query) {
            $products = Product::where('name', 'like', "%{$query}%")
                              ->orWhere('description', 'like', "%{$query}%")
                              ->with('category')
                              ->get();
        } else {
            $products = Product::with('category')->get();
        }
        
        return view('products.index', compact('products', 'categories', 'query'));
    }

    public function byCategory($categoryId)
    {
        $categories = Category::all();
        $products = Product::where('category_id', $categoryId)
                          ->with('category')
                          ->get();
        
        return view('products.index', compact('products', 'categories'));
    }
}