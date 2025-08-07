<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PetitionProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'petition_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    public function petition()
    {
        return $this->belongsTo(Petition::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
