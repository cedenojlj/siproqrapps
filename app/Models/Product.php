<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'classification_id',
        'type',
        'size',
        'GN',
        'GW',
        'Box',
        'invoice_number',
        'stock',
    ];

    public function classification()
    {
        return $this->belongsTo(Classification::class);
    }

    public function prices()
    {
        return $this->hasMany(Price::class);
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'product_warehouses')->withPivot('stock');
    }

    public function petitions()
    {
        return $this->belongsToMany(Petition::class, 'petition_products')->withPivot(['quantity', 'price', 'subtotal']);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_products')->withPivot(['quantity', 'price', 'subtotal']);
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
