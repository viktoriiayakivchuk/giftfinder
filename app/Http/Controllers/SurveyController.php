<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Product;

class SurveyController extends Controller
{
    /**
     * По G.
     * C.
     */
    public function index()
    {
        // G (Категорії, крім "Універсальних", оскільки стать важлива)
        $categories = Category::where('name', '!=', 'Універсальні')->get();
        
        // G (Теги)
        $tags = Tag::all();

        return view('survey.index', compact('categories', 'tags'));
    }

    /**
     * П.
     * V (Варіант Б: Система Балів).
     */
    public function results(Request $request)
    {
        // 1. В.
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'price_range' => 'required|string',
            'tags'        => 'nullable|array',
            'tags.*'      => 'integer|exists:tags,id',
        ]);

        // 2. Р (м.
        list($minPrice, $maxPrice) = explode('-', $validated['price_range']);

        // 3. О (Категорія)
        $products = Product::where('category_id', $validated['category_id'])
                            ->with('tags') // З.
                            ->get();

        $scores = []; // М.

        // 4. Л (Варіант Б)
        foreach ($products as $product) {
            $score = 0;

            // Б (+5 балів)
            if ($maxPrice == '999999') {
                if ($product->price >= $minPrice) {
                    $score += 5;
                }
            } else {
                if ($product->price >= $minPrice && $product->price <= $maxPrice) {
                    $score += 5;
                }
            }

            // Т (+10 балів за кожен збіг)
            if (!empty($validated['tags'])) {
                $productTagIds = $product->tags->pluck('id')->toArray();
                foreach ($validated['tags'] as $tagId) {
                    if (in_array($tagId, $productTagIds)) {
                        $score += 10; // Д.
                    }
                }
            }

            // 5. З.
            if ($score > 0) {
                $scores[$product->id] = $score;
            }
        }

        // 6. С.
        arsort($scores); // С (збереженням ключів)

        // 7. О (т.
        $sortedProductIds = array_keys($scores);
        
        // В (в.
        $finalProducts = Product::whereIn('id', $sortedProductIds)
                                ->orderByRaw('FIELD(id, ' . implode(',', $sortedProductIds) . ')')
                                ->get();

        // 8. П.
        return view('survey.results', [
            'products' => $finalProducts,
            'category' => Category::find($validated['category_id']),
            'tags_count' => count($validated['tags'] ?? []),
        ]);
    }
}
