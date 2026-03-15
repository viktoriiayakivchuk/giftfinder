<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class APPController extends Controller
{
    public function homepage()
    {
        return view('homepage');
    }

    public function about()
    {
        return view('about');
    }

    public function catalog(){
        $userId = Auth::id(); // Отримуємо ID поточного користувача

     $products = Product::with('category') // Завантажуємо категорію (якщо треба)
        ->select('products.*')
        ->selectRaw('EXISTS (SELECT 1 FROM favorites WHERE favorites.product_id = products.id AND favorites.user_id = ?) as is_favorite', [$userId])
        ->get();

   // return response()->json($products);
        //print_r($products);
        return view('catalog.index', compact('products'));
    }
}