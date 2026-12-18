<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryProduct extends Model
{
    protected $table = 'enquiries_products';

    protected $fillable = [
        'uuid',
        'enquiry_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price'
    ];

    public function enquiry()
    {
        return $this->belongsTo(
            Enquiry::class,
            'enquiry_id',
            'id'
        );
    }

    public function product()
    {
        return $this->belongsTo(
            Product::class,
            'product_id',
            'id'
        );
    }
}