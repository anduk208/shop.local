<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Получение списка всех категории
    public function index()
    {
        return Category::all();
    }

    // 2. Получение категории по ID
    public function show(Category $category)
    {
        return $category;
    }

    // 3. Создание категории
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        return Category::create($validated);
    }

    // 4. Редактирование категории
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $category->update($validated);
        return $category;
    }

    // 5. Удаление категории
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->noContent();
    }
}
