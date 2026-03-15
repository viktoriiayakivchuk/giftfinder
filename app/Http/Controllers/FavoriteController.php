<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggleFavorite($id)
    {
        $user = Auth::user();
        $product = Product::findOrFail($id);

        $existingFavorite = Favorite::where([
            'user_id' => $user->id,
            'product_id' => $product->id
        ])->first();

        if ($existingFavorite) {
            $existingFavorite->delete();
            $status = false;
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'product_id' => $product->id
            ]);
            $status = true;
        }

        return response()->json([
            'success' => true, 
            'favorited' => $status,
            'message' => $status 
                ? 'Товар додано до вподобаних' 
                : 'Товар видалено з вподобаних'
        ]);
    }

    public function profile()
    {
        $user = Auth::user();
        
        $favorites = $user->favorites;

        return view('user.profile', compact('favorites'));
    }
}