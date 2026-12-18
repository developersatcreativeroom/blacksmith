<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private $pagerecords;
    private $prefix = 'admin.';
    private $folder = 'blogs.categories.';


    public function  __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }


    //Index Function 
    public function index(Request $request)
    {
        $page = $request->page;
        $rows = BlogCategory::latest()->paginate($this->pagerecords, ['*'], 'page', $page);
        $data = array('rows' => $rows);
        return view($this->prefix . $this->folder . 'index')->with($data);
    }


    // Create or Edit Function 
    public function createoredit($uuid = null)
    {
        $category = null;

        if ($uuid) {
            $category = BlogCategory::where('uuid', $uuid)->firstOrFail();
        }

        return view($this->prefix . $this->folder . 'createoredit', compact('category'));
    }


    // Save or Update Category Function
    public function saveOrUpdate(Request $request, $uuid = null)
    {

        try {
            $rules = [
                'name' => 'required|string|max:255',
                'slug' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^[a-z0-9-]+$/',
                    Rule::unique('blog_categories')->ignore($uuid, 'uuid'),
                ],
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean|in:0,1',
            ];


            $validated = $request->validate($rules);

            // UUID
            $uuid = $uuid ?? (string) Str::uuid();

            // Create or Update Category
            $category = BlogCategory::updateOrCreate(
                ['uuid' => $uuid],
                $validated
            );

            return redirect()
                ->route('admin.blogs.categories.index')
                ->with('success', $category->wasRecentlyCreated ? 'Category created successfully!' : 'Category updated successfully!');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Destroy Function
    public function destroy(string $uuid): RedirectResponse
    {
        try {

            $category = BlogCategory::where('uuid', $uuid)->first();

            if (!$category) {
                return redirect()
                    ->back()
                    ->with('error', 'Record not found.');
            }

            // Soft delete
            $category->delete();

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
            $blog = BlogCategory::where('uuid', $uuid)->firstOrFail();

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
