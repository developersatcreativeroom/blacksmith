<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    private $pagerecords;
    private $prefix = 'admin.';
    private $folder = 'dashboard.';

    public function  __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }
    //Index Function
    public function index()
    {
        // Counts 
        $userCount = User::count();
        $blogCount = Blog::count();
        $productCount = Product::count();
        $enquiryCount = Enquiry::count();
        $eventCount = Blog::where('type', 'trade')->count();

        // Recent users table
         $recentUsers = User::with('role')->latest()->take(5)->get();
        $recentBlogs = Blog::with('category')->where('type','blog')->latest()->take(10)->get();
        $recentEvents = Blog::where('type','trade')->latest()->take(10)->get();
        $recentEnquiries = Enquiry::with('products')->latest()->take(5)->get();
        $latestBlogs = [];

        return view($this->prefix . $this->folder . 'index', compact(
            'userCount',
            'blogCount',
            'productCount',
            'enquiryCount',
            'eventCount',
            'recentUsers',
            'recentBlogs',
            'recentEvents',
            'recentEnquiries',
            'latestBlogs'
        ));
    }
}
