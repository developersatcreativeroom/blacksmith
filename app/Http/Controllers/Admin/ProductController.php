<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Media;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private $pagerecords;
    private $prefix = 'admin.';
    private $folder = 'products.';

    public function __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    // Index Function
    public function index(Request $request)
    {
        $page = $request->page;

        $rows = Product::with('category')
            ->when($request->filled('product_category_id'), function ($query) use ($request) {
                $query->where('product_category_id', $request->product_category_id);
            })
            ->when($request->filled('sku'), function ($query) use ($request) {
                $query->where('sku', 'like', '%' . $request->sku . '%');
            })
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->latest()
            ->paginate($this->pagerecords, ['*'], 'page', $page)
            ->appends($request->query());

        $categories = ProductCategory::where('is_active', 1)
            ->orderBy('name')
            ->get();

        $data = [
            'rows'       => $rows,
            'categories' => $categories,
        ];

        return view($this->prefix . $this->folder . 'index')->with($data);
    }

    // Create Or Edit Function
 public function createoredit($uuid = null)
{
    $product = null;

    $categories = ProductCategory::where('is_active', 1)
        ->orderBy('name')
        ->get();

    if ($uuid) {

        $product = Product::with('media')
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    return view(
        $this->prefix . $this->folder . 'createoredit',
        compact('product', 'categories')
    );
}

    // Save Or Update Function
public function saveOrUpdate(Request $request, $uuid = null)
{
    try {
        // dd($request->file('gallery_images'));

        if ($request->has('delete_media')) {

            $request->merge([
                'delete_media' => array_values(array_filter(
                    (array) $request->delete_media,
                    fn ($id) => $id !== null && $id !== ''
                )),
            ]);
        }

        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('products')->ignore($uuid, 'uuid'),
            ],

            'product_category_id' => 'required|exists:product_categories,id',

            'sku' => [
                'required',
                'string',
                'max:255',
              
            ],

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'delete_media' => 'nullable|array',
            'delete_media.*' => 'integer|exists:media,id',

            'price' => 'required|numeric|min:0',

            'sale_price' => 'nullable|numeric|min:0',

            'stock' => 'required|integer|min:0',

            'short_description' => 'nullable|string',

            'description' => 'nullable|string',

            'seo_title' => 'nullable|string|max:255',

            'seo_description' => 'nullable|string',

            'seo_keywords' => 'nullable|string',

            'is_active' => 'nullable|boolean',
        ]);

        $uuid = $uuid ?: Str::uuid()->toString();

        $existingProduct = Product::where('uuid', $uuid)->first();

        if ($request->hasFile('image')) {

            $validated['image'] = \App\Helper::uploadFile(
                $request->file('image'),
                'products/items/' . $uuid
            );

        } elseif ($existingProduct) {

            $validated['image'] = $existingProduct->image;
        }

        $product = Product::updateOrCreate(
            ['uuid' => $uuid],
            $validated
        );

        if ($request->filled('delete_media')) {

            $mediaItems = Media::whereIn('id', $request->delete_media)->get();

            foreach ($mediaItems as $media) {
                MediaController::delete($media);
            }
        }

        if ($request->hasFile('gallery_images')) {

            foreach ($request->file('gallery_images') as $galleryImage) {

                if (!$galleryImage->isValid()) {
                    continue;
                }
MediaController::upload(
    file: $galleryImage,
    relatedId: $product->id,
    relatedType: Product::class,
    folder: 'products/gallery/' . $product->uuid,
    extra: [
        'title'       => $product->name,
        'description' => null,
        'alt_text'    => $product->name,
        'media_type'  => 'image',
        'sort_order'  => 0,
        'status'      => true,

        'is_thumb'    => true,
        'thumb_size'  => '150x150',
    ]
);
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                $existingProduct
                    ? 'Product updated successfully!'
                    : 'Product created successfully!'
            );

    } catch (\Throwable $e) {

        Log::error('Product save/update failed', [
            'uuid'  => $uuid,
            'error' => $e->getMessage(),
        ]);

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

            $product = Product::where('uuid', $uuid)->first();

            if (!$product) {

                return redirect()
                    ->back()
                    ->with('error', 'Record not found.');
            }

            $product->delete();

            return redirect()
                ->back()
                ->with('success', 'Record deleted successfully.');
        } catch (\Throwable $e) {

            Log::error('Delete failed', [
                'uuid'  => $uuid,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Toggle Status Function
    public function togglestatus(string $uuid)
    {
        try {

            $product = Product::where('uuid', $uuid)->firstOrFail();

            $product->is_active = !$product->is_active;

            $product->save();

            return response()->json([
                'success' => true,
                'status'  => $product->is_active
            ]);
        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Status update failed'
            ], 500);
        }
    }
}
