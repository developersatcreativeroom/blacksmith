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

class EventController extends Controller
{
    private $pagerecords;
    private $prefix = 'admin.';
    private $folder = 'events.';


    public function  __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }


    //Index Function 
    public function index(Request $request)
    {
        $page = $request->page;
        $rows = Blog::latest()->where('type','trade')->paginate($this->pagerecords, ['*'], 'page', $page);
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

        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'required|string|max:255|unique:blogs,slug,' . ($uuid ?? 'NULL') . ',uuid',
            'event_start_date'  => 'nullable|date',
            'event_end_date'    => 'nullable|date|after_or_equal:event_start_date',
            'venue'             => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:255',
            'state'             => 'nullable|string|max:255',
            'country'           => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'banner_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'is_active'         => 'nullable|boolean',
        ]);

        $validated['uuid'] = $uuid ?? (string) Str::uuid();
        $validated['type'] = 'trade';
        $validated['is_active'] = $request->boolean('is_active');

        $event = Blog::updateOrCreate(
            ['uuid' => $validated['uuid']],
            collect($validated)
                ->except(['image', 'banner_image'])
                ->toArray()
        );

        if ($request->hasFile('image')) {
                Helper::uploadFile(
                    file: $request->file('image'),
                    directory: 'blogs',
                    uuid: $validated['uuid'],
                    model: $event,
                    column: 'image'
                );
            }

        if ($request->hasFile('banner_image')) {
            Helper::uploadFile(
                file: $request->file('banner_image'),
                 directory: 'blogs/banner_image',
                uuid: $validated['uuid'],
                model: $event,
                column: 'banner_image'
            );
        }

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                $event->wasRecentlyCreated
                    ? 'Trade Event created successfully!'
                    : 'Trade Event updated successfully!'
            );

    } catch (\Throwable $e) {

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

            $blog = Blog::where('uuid', $uuid)->first();

            // dd($blog,$uuid);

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
