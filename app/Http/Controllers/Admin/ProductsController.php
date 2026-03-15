<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // <--- Важливо для видалення файлів

class ProductsController extends Controller
{
    /**
     * Показує список всіх продуктів.
     */
    public function index()
    {
        $products = Product::with('category', 'tags')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Показує форму для створення продукту.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.products.create', compact('categories', 'tags'));
    }

    /**
     * Зберігає новий продукт.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validatedData['image'] = $imageName;
        }

        $product = Product::create($validatedData);
        $product->tags()->sync($request->tags); // <--- Магія присвоєння тегів

        return redirect()->route('products.index')
                         ->with('success', 'Продукт успішно створено.');
    }

    /**
     * Показує форму для редагування продукту.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.products.edit', compact('product', 'categories', 'tags'));
    }

    /**
     * Оновлює продукт.
     */
    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        if ($request->hasFile('image')) {
            // Видаляємо старе зображення, якщо воно є
            if ($product->image && File::exists(public_path('images/' . $product->image))) {
                File::delete(public_path('images/' . $product->image));
            }
            
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validatedData['image'] = $imageName;
        }

        $product->update($validatedData);
        $product->tags()->sync($request->tags); // <--- Магія оновлення тегів

        return redirect()->route('products.index')
                         ->with('success', 'Продукт успішно оновлено.');
    }

    /**
     * Видаляє продукт.
     */
    public function destroy(Product $product)
    {
        // Видаляємо зображення з папки
        if ($product->image && File::exists(public_path('images/' . $product->image))) {
            File::delete(public_path('images/' . $product->image));
        }
        
        $product->delete();
        return redirect()->route('products.index')
                         ->with('success', 'Продукт успішно видалено.');
    }
}