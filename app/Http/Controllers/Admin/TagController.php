<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Показує список всіх тегів.
     */
    public function index()
    {
        $tags = Tag::latest()->get();
        return view('admin.tags.index', compact('tags'));
    }

    /**
     * Показує форму для створення нового тегу.
     */
    public function create()
    {
        return view('admin.tags.create');
    }

    /**
     * Зберігає новий тег у базі даних.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:tags',
        ]);

        // ВИПРАВЛЕНО: Використовуємо $validatedData замість $request->all()
        Tag::create($validatedData);

        return redirect()->route('tags.index')
                         ->with('success', 'Тег успішно створено.');
    }

    /**
     * Показує форму для редагування тегу.
     */
    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Оновлює тег у базі даних.
     */
    public function update(Request $request, Tag $tag)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
        ]);

        // ВИПРАВЛЕНО: Використовуємо $validatedData замість $request->all()
        $tag->update($validatedData);

        return redirect()->route('tags.index')
                         ->with('success', 'Тег успішно оновлено.');
    }

    /**
     * Видаляє тег з бази даних.
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('tags.index')
                         ->with('success', 'Тег успішно видалено.');
    }
}


