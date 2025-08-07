<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_warehouses')->withPivot('stock');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
