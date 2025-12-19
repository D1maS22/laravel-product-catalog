<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Список категорій
    public function index()
    {
        $categories = Category::paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    // Форма створення
    public function create()
    {
        return view('admin.categories.create');
    }

    // Збереження
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|unique:categories,name',
            'slug' => 'required|unique:categories,slug',
        ]);

        Category::create($attributes);

        return redirect()->route('admin.categories.index')->with('success', 'Категорію створено!');
    }

    // Видалення
    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Категорію видалено!');
    }
}