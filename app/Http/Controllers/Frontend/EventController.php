<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class EventController extends Controller
{
    private $pagerecords;
    private $prefix = 'frontend.';
    private $folder = 'events.';

    public function __construct()
    {
        $this->pagerecords = config('constants.FRONTEND_PAGE_RECORDS');
    }

    // Index Function
    public function index($category_uuid = null)
    {

        $category = null;

        $blogs = Blog::select(
            'id',
            'uuid',
            'title',
            'slug',
            'venue',
            'venue',
                'city',
                'state',
                'country',
            'author',
            'post_date',
            'image',
            'short_description'
        )
            ->where('is_active', 1)
            ->where('type', 'trade');


        if ($category_uuid) {

            $category = BlogCategory::select(
                'id',
                'uuid',
                'name',
                'slug'
            )
                ->where('uuid', $category_uuid)
                ->where('is_active', 1)
                ->firstOrFail();

            $blogs->where(
                'blog_category_id',
                $category->id
            );
        }


        $blogs = $blogs
            ->latest()
            ->paginate($this->pagerecords);


        return view(
            $this->prefix . $this->folder . 'index',
            compact(
                'blogs',
                'category'
            )
        );
    }


    public function details($slug)
    {
        try {

            $event = Blog::select(
                'id',
                'uuid',
                'title',
                'slug',
                'event_start_date',
                'event_end_date',
                'venue',
                'city',
                'state',
                'country',
                'short_description',
                'description',
                'image',
                'banner_image'
            )
                ->where('slug', $slug)
                ->where('is_active', 1)
                ->firstOrFail();

            $recentBlogs = Blog::select(
                'id',
                'title',
                'slug',
                'image',
                'post_date'
            )
                ->where('is_active', 1)
                ->where('id', '!=', $event->id)
                ->latest()
                ->take(5)
                ->get();

            $categories = BlogCategory::select(
                'id',
                'name',
                'slug'
            )
                ->where('is_active', 1)
                ->get();

            $products = Product::select(
                'id',
                'name'
            )
                ->active()
                ->orderBy('name', 'ASC')
                ->get();

            return view(
                $this->prefix . $this->folder . 'details',
                compact(
                    'event',
                    'products',
                    'recentBlogs',
                    'categories'

                )
            );
        } catch (\Throwable $e) {

            abort(404);
        }
    }
}
