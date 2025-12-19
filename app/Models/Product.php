<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'description', 'price', 'image_path'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function scopeFilter($query, array $filters)
    {
        if ($filters['search'] ?? false) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                  ->orWhere('description', 'like', '%' . request('search') . '%');
            });
        }

        if ($filters['category'] ?? false) {
            $query->where('category_id', request('category'));
        }
        
        if ($filters['min_price'] ?? false) {
            $query->where('price', '>=', request('min_price'));
        }
        
        if ($filters['max_price'] ?? false) {
            $query->where('price', '<=', request('max_price'));
        }
    }
}
