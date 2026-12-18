<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogCategory extends Model
{
    use SoftDeletes;
    // Define the table name 
    public $table = 'blog_categories';

    // Define the fillable columns
    protected $fillable = ['uuid', 'name', 'slug', 'description', 'is_active', 'created_at', 'updated_at', 'deleted_at'];

    
}
