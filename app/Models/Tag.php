<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    /**
     * Атрибути, які можна масово призначати.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name', // <--- ОСЬ ЦЕЙ РЯДОК ВИРІШУЄ ПОМИЛКУ
    ];

    /**
     * Зв'язок "багато-до-багатьох" з продуктами.
     * Один тег може належати багатьом продуктам.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    /**
     * Вказуємо Laravel, що ця таблиця не має
     * колонок 'created_at' та 'updated_at'.
     */
    public $timestamps = false;
}

