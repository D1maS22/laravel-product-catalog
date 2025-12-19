<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Поля, які можна заповнювати
    protected $fillable = ['category_id', 'name', 'description', 'price', 'image_path'];

    // Товар належить одній категорії
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    // Фільтрація (для пошуку на сайті)
    public function scopeFilter($query, array $filters)
    {
        // Пошук за словом
        if ($filters['search'] ?? false) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                  ->orWhere('description', 'like', '%' . request('search') . '%');
            });
        }

        // Фільтр по категорії
        if ($filters['category'] ?? false) {
            $query->where('category_id', request('category'));
        }

        // Фільтр по ціні
        if ($filters['min_price'] ?? false) {
            $query->where('price', '>=', request('min_price'));
        }
        if ($filters['max_price'] ?? false) {
            $query->where('price', '<=', request('max_price'));
        }
    }
}

php
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', 
    ];