<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'enquiries';

    protected $fillable = [
        'uuid',
        'user_id',
        'product_id',
        'type',
        'address_id',
        'street_address',
        'city',
        'state',
        'country',
        'zip_code',
        'name',
        'email',
        'phone',
        'company_name',
        'subject',
        'message',
        'is_read',
        'is_replied'
    ];

    protected $casts = [
        'is_read'     => 'boolean',
        'is_replied'  => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'deleted_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function products()
    {
        return $this->hasMany(
            EnquiryProduct::class,
            'enquiry_id',
            'id'
        );
    }
    
   
}