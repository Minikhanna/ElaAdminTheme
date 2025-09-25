<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $table ='invoices';
  
      protected $fillable = [
        'invoice_to','invoice_number','customer','invoice_date','due_date','reference_number', 'product','phone', 'total', 'paid', 'payment_mode', 'balance', 'status','discount_type','tax'
    ];
    public function category()
    {
        return $this->belongsTo(Catagory::class, 'category_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer');
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'product');
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'units');
    }

}
