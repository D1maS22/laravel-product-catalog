<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Головна сторінка каталогу
    public function index()
    {
        // Беремо товари, фільтруємо їх (якщо є запит) і робимо пагінацію по 9 штук
        $products = Product::latest()
            ->filter(request(['search', 'category', 'min_price', 'max_price']))
            ->paginate(9)
            ->withQueryString();

        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    // Сторінка одного товару
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}