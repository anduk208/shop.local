<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. Получение списка всех товаров
    public function index()
    {
        return Product::with('category')->get();
    }

    // 2. Получение товара по ID
    public function show(Product $product)
    {
        return $product->load('category');
    }

    // 3. Создание товара
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:0',
            'is_available' => 'boolean',
            'category_id' => 'required|exists:categories,id'
        ]);

        return Product::create($validated);
    }

    // 4. Редактирование товара
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:0',
            'is_available' => 'boolean',
            'category_id' => 'required|exists:categories,id'
        ]);

        $product->update($validated);
        return $product;
    }

    // 5. Удаление товара
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->noContent();
    }

    // 6. Получение всех товаров определённой категории
    public function byCategory($categoryId)
    {
        return Product::where('category_id', $categoryId)->with('category')->get();
    }
}
