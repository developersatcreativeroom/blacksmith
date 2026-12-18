<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private $prefix = 'frontend.';
    private $folder = 'home.';

    private $pagerecords;

    public function __construct() {
        $this->pagerecords=15;
    }


   //Index function
public function index()
{
    $products = Product::active()
    ->orderBy('id')
    ->take(10)
    ->get();

         $blogs = Blog::with('category')
        ->latest()
        ->where('type','blog')
        ->take(3)
        ->get();

    $categories = ProductCategory::where('is_active', 1)
        ->orderBy('id')
        ->limit(6)
        ->get();


    return view($this->prefix . $this->folder . 'index', compact('products', 'blogs', 'categories'));
}



    //About function
    public function about(){
         return view($this->prefix . 'about.index');
    }


    //Capabilities function
    public function capabilities(){
         return view($this->prefix . 'capabilities.index');
    }


    //Gallery function
    public function gallery(){
         return view($this->prefix . 'gallery.index');
    }


    //Videos function
    public function videos(){
         return view($this->prefix . 'videos.index');
    }

    // Trade Events function
    public function events(){
        return view($this->prefix.'events.index');
    }
}
