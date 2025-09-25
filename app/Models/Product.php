<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Catagory;
use App\Models\Unit;
class Product extends Model
{
    use HasFactory;

  protected $table ='products1';

    protected $fillable = [
        'item_type',
        'name',
        'description',
       'selling_price',
        'purchase_price',
        'quantity',
        'units',
        'discount_type',
        'tax',
        'alert_quantity',
        'product_image',
        'category_id',

    ];
	public function category()
    {
        return $this->belongsTo(Catagory::class, 'category_id');
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'units');
    }
}
