<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Створюємо таблицю 'product_tag'
        Schema::create('product_tag', function (Blueprint $table) {
            // ID продукту (зв'язок з таблицею products)
            $table->foreignId('product_id')
                  ->constrained()
                  ->onDelete('cascade');
            
            // ID тегу (зв'язок з таблицею tags)
            $table->foreignId('tag_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Встановлюємо первинний ключ (щоб уникнути дублікатів)
            $table->primary(['product_id', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_tag');
    }
};