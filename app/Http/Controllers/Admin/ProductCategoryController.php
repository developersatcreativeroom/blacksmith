<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductCategoryController extends Controller
{
    // Page records
    private $pagerecords;

    // View prefix
    private $prefix = 'admin.';

    // View folder
    private $folder = 'products.categories.';

    // Constructor
    public function __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    // Index Function
    public function index(Request $request)
    {
        // Current page
        $page = $request->page;

        // Fetch records
        $rows = ProductCategory::latest()
            ->paginate($this->pagerecords, ['*'], 'page', $page);

        // Data array
        $data = [
            'rows' => $rows
        ];

        // Return view
        return view($this->prefix . $this->folder . 'index')->with($data);
    }

    // Create Or Edit Function
    public function createoredit($uuid = null)
{
    $category = null;

    if ($uuid) {

        $category = ProductCategory::where(
            'uuid',
            $uuid
        )->firstOrFail();
    }

    $parentCategories = ProductCategory::where(
            'is_active',
            1
        )
        ->whereNull('parent_category_id')
        ->when($category, function ($q) use ($category) {

            $q->where('id', '!=', $category->id);
        })
        ->orderBy('name')
        ->get();

    return view(
        $this->prefix . $this->folder . 'createoredit',
        compact(
            'category',
            'parentCategories'
        )
    );
}

    // Save Or Update Function
    public function saveOrUpdate(Request $request, $uuid = null)
    {
        try {

            // Validation rules
          $rules = [

    'name' => 'required|string|max:255',

    'parent_category_id' => 'nullable|exists:product_categories,id',

    'slug' => [
        'required',
        'string',
        'max:255',
        'regex:/^[a-z0-9-]+$/',
        Rule::unique('product_categories')->ignore($uuid, 'uuid'),
    ],

    'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

    'description' => 'nullable|string',

    'seo_title' => 'nullable|string|max:255',

    'seo_description' => 'nullable|string',

    'seo_keywords' => 'nullable|string',

    'is_active' => 'nullable|boolean|in:0,1',
];

            // Validate request
            $validated = $request->validate($rules);

            // Generate UUID
            $uuid = $uuid ?? Str::uuid()->toString();

            // Find existing category
            $category = ProductCategory::where('uuid', $uuid)->first();

            // Upload image
            if ($request->hasFile('image')) {

                $file = $request->file('image');

                $filename = time() . '.' . $file->getClientOriginalExtension();

                $destinationPath = public_path('storage/products/categories/' . $uuid);

                // Create folder if not exists
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                // Move file
                $file->move($destinationPath, $filename);

                // Save image path
                $validated['image'] = 'storage/products/categories/' . $uuid . '/' . $filename;
            } else {

                // Keep old image on update
                if ($category) {
                    $validated['image'] = $category->image;
                }
            }

            // Create or update category
            ProductCategory::updateOrCreate(
                ['uuid' => $uuid],
                $validated
            );

            // Redirect response
            return redirect()
                ->route('admin.products.categories.index')
                ->with(
                    'success',
                    $category
                        ? 'Category updated successfully!'
                        : 'Category created successfully!'
                );
        } catch (\Throwable $e) {

            // Error response
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Destroy Function
    public function destroy(string $uuid): RedirectResponse
    {
        try {

            // Find category
            $category = ProductCategory::where('uuid', $uuid)->first();

            // Check category exists
            if (!$category) {
                return redirect()
                    ->back()
                    ->with('error', 'Record not found.');
            }

            // Soft delete
            $category->delete();

            // Success response
            return redirect()
                ->back()
                ->with('success', 'Record deleted successfully.');
        } catch (\Throwable $e) {

            // Log error
            Log::error('Delete failed', [
                'uuid'  => $uuid,
                'error' => $e->getMessage()
            ]);

            // Error response
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Toggle Status Function
    public function togglestatus(string $uuid)
    {
        try {

            // Find category
            $category = ProductCategory::where('uuid', $uuid)->firstOrFail();

            // Toggle status
            $category->is_active = !$category->is_active;

            // Save status
            $category->save();

            // Success response
            return response()->json([
                'success' => true,
                'status'  => $category->is_active
            ]);
        } catch (ModelNotFoundException $e) {

            // Not found response
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        } catch (\Throwable $e) {

            // Error response
            return response()->json([
                'success' => false,
                'message' => 'Status update failed'
            ], 500);
        }
    }
}
