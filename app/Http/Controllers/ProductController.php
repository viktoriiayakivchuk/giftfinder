<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::find($id);
        return view('catalog.show', compact('product'));
    }

    public function toggleFavorite($id)
    {
        $user = Auth::user();  
        $product = Product::findOrFail($id); 

        $favorite = $user->favorites()->where('product_id', $product->id)->first();

        if ($favorite) {
            $favorite->delete();
        } else {
            $user->favorites()->create(['product_id' => $product->id]);
        }

        return redirect()->route('catalog.index');  
    }
    public function women()
    {
        $products = Product::where('category_id', 1)->get(); 

        return view('catalog.women', compact('products'));
    }

    public function men()
    {
        $products = Product::where('category_id', 2)->get(); 

        return view('catalog.men', compact('products'));
    }

    public function kids()
    {
        $products = Product::where('category_id', 3)->get(); 

        return view('catalog.kids', compact('products'));
    }

    public function uni()
    {
        $products = Product::where('category_id', 4)->get(); 

        return view('catalog.uni', compact('products'));
    }
    public function selectCategory(Request $request)
{
    $category = $request->input('category');  

    $validCategories = ['women', 'men', 'children'];
}
}

