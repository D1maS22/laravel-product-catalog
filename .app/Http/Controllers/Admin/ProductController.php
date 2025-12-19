<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Список товарів в адмінці
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    // Форма створення товару
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // Збереження нового товару
    public function store(Request $request)
    {
        // 1. Валідація (перевірка) даних
        $attributes = $request->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 2. Завантаження картинки
        if ($request->hasFile('image')) {
            $attributes['image_path'] = $request->file('image')->store('products', 'public');
        }

        // 3. Створення запису в БД
        Product::create($attributes);

        return redirect()->route('admin.products.index')->with('success', 'Товар додано!');
    }

    // Видалення товару
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Товар видалено!');
    }
}