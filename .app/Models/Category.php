<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Дозволяємо масове заповнення цих полів
    protected $fillable = ['name', 'slug'];

    // Категорія має багато товарів
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}