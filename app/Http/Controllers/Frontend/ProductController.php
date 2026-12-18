<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{

     private $pagerecords;
     private $prefix = 'frontend.';
     private $folder = 'products.';


     public function  __construct()
    {
        $this->pagerecords = config('constants.FRONT_PAGE_RECORDS');
    }



     //Index function
   public function index($category_uuid = null)
{
    $category = null;
    
   
    if ($category_uuid) {

        $category = ProductCategory::where('slug', $category_uuid)->firstOrFail();

        $products = Product::active()
        ->activeCategory()
        ->sortByCategory()
            ->where('product_category_id', $category->id)
           
            ->paginate($this->pagerecords);

    } else {

        $products = Product::active()
        ->activeCategory()
        ->sortByCategory()
          
            ->paginate($this->pagerecords);
    }

    $productCategories = $this->categoriesWithProducts()
        ->when($category, fn ($query) => $query->where('id', $category->id))
        ->get();

    return view($this->prefix . $this->folder . 'index', compact('products', 'category', 'productCategories'));
}



   public function details($category=null,$uuid = null)
{
    
    
        $product = Product::with('category')->where('slug', $uuid)->firstOrFail();

    // Products are shown as cards on their category page, so old detail links land on the card.
    $categoryUrl = $product->category
        ? route('products.index', ['category_uuid' => $product->category->slug])
        : route('products.index');

    return redirect()->to($categoryUrl . '#' . $product->slug, 301);
}

    // Active categories that have active products, each with its products in order.
    private function categoriesWithProducts()
    {
        return ProductCategory::where('is_active', 1)
            ->whereHas('products', fn ($query) => $query->active())
            ->with(['products' => fn ($query) => $query->active()->with('category')->orderBy('id')])
            ->orderBy('id');
    }


     //Filter Function 
    public function filter(Request $request)
{
    try {

        $search = $request->search;

        $products = Product::active()
            ->where('name', 'LIKE', '%' . $search . '%')
            ->latest()
            ->paginate($this->pagerecords);

        if ($products->count() > 0) {

            return view('frontend.products.index', compact('products', 'search'));

        }

        return back()->with('error', 'Product does not found.');

    } catch (\Exception $e) {

        return back()->with('error', $e->getMessage());

    }
}
}
