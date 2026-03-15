<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Tag;  // <-- Додано
use App\Models\User; // <-- Додано

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
    ];

    /**
     * Зв'язок з Категорією (ваш код)
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Зв'язок з Користувачами (для "вподобаного") (ваш код)
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'favorites', 'product_id', 'user_id');
    }

    /**
     * НОВИЙ ЗВ'ЯЗОК з Тегами
     * (ВИРІШУЄ ПОМИЛКУ "METHOD NOT FOUND")
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
