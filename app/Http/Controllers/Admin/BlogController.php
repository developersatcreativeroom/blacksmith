<?php

namespace App\Http\Controllers\Admin;

use App\Helper;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    private $pagerecords;
    private $prefix = 'admin.';
    private $folder = 'blogs.';


    public function  __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }


    //Index Function 
    public function index(Request $request)
    {
        $page = $request->page;
        $rows = Blog::latest()->where('type','blog')->paginate($this->pagerecords, ['*'], 'page', $page);
        $data = array('rows' => $rows);
        return view($this->prefix . $this->folder . 'index')->with($data);
    }


    // Create or Edit Function 
    public function createoredit($uuid = null)
    {
        $post = null;

        if ($uuid) {
            $post = Blog::where('uuid', $uuid)->firstOrFail();
        }
        $authors = Helper::readJSONData('authors.json');
        // dd($authors);
        $categories = BlogCategory::where('is_active', 1)->latest()->get();

        return view($this->prefix . $this->folder . 'createoredit', compact('post', 'categories', 'authors'));
    }



    public function saveOrUpdate(Request $request, $uuid = null)
    {

  
        try {
            $rules = [
                'title'             => 'required|string|max:255',
                'slug'              => 'required|string|max:255|unique:blogs,slug,' . ($uuid ?? 'NULL') . ',uuid',
                'short_description' => 'nullable|string',
                'description'       => 'nullable|string',
                'blog_category_id'  => 'nullable|exists:blog_categories,id',
                'author'            => 'nullable|string|max:255',
                'post_date'         => 'nullable|date',
                'seo_title'         => 'nullable|string|max:255',
                'seo_description'   => 'nullable|string|max:255',
                'seo_keywords'      => 'nullable|string|max:255',
                'cta_first_title'   => 'nullable|string|max:255',
                'cta_first_url'     => 'nullable|url|max:255',
                'cta_last_title'    => 'nullable|string|max:255',
                'cta_last_url'      => 'nullable|url|max:255',
                'faqs'              => 'nullable|array',
                'faqs.*.question'   => 'nullable_with:faqs|string|max:500',
                'faqs.*.answer'     => 'nullable_with:faqs|string',
                'is_active'         => 'nullable|boolean',
                'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ];
            $validated = $request->validate($rules);
            $validated['uuid'] = $uuid ?? (string) Str::uuid();
             $validated['type'] = 'blog';
            $validated['is_active'] = $request->boolean('is_active');
            if ($request->filled('faqs')) {
                $validated['faqs'] = array_values(
                    array_filter($request->faqs, function ($faq) {
                        return !empty($faq['question']) && !empty($faq['answer']);
                    })
                );
            } else {
                $validated['faqs'] = null;
            }
            $blog = Blog::updateOrCreate(
                [
                    'uuid' => $validated['uuid']
                ],
                collect($validated)->except('image')->toArray()
            );
            if ($request->hasFile('image')) {
                Helper::uploadFile(
                    file: $request->file('image'),
                    directory: 'blogs',
                    uuid: $validated['uuid'],
                    model: $blog,
                    column: 'image'
                );
            }
            return redirect()
                ->route('admin.blogs.index')
                ->with(
                    'success',
                    $blog->wasRecentlyCreated
                        ? 'Blog created successfully!'
                        : 'Blog updated successfully!'
                );
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }











    // Destroy Function
    public function destroy(string $uuid): RedirectResponse
    {
        try {

            $blog = Blog::where('uuid', $uuid)->first();

            if (!$blog) {
                return redirect()
                    ->back()
                    ->with('error', 'Record not found.');
            }

            // Soft delete
            $blog->delete();

            return redirect()
                ->back()
                ->with('success', 'Record deleted successfully.');
        } catch (\Throwable $e) {

            Log::error('Delete failed', [
                'uuid' => $uuid,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }





    // Toggle Status
    public function togglestatus(string $uuid)
    {
        try {
            $blog = Blog::where('uuid', $uuid)->firstOrFail();

            $blog->is_active = !$blog->is_active;
            $blog->save();

            return response()->json([
                'success' => true,
                'status'  => $blog->is_active
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status update failed'
            ], 500);
        }
    }
}
