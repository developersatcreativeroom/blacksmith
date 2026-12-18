<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnquiryController extends Controller
{
    private $pagerecords;
    private $prefix = 'admin.';
    private $folder = 'enquiries.';

    public function __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    // INDEX
    public function index(Request $request)
    {
        $page = $request->page;
        $type = $request->type;

        $rows = Enquiry::with([
                'user',
                'products'
            ])
            ->when($type === 'product', function ($query) {
                $query->where('type', 'product');
            })
            ->when($type === 'catalogue_download', function ($query) {
                $query->where('type', 'catalogue_download');
            })
            ->when($type === 'contact', function ($query) {
                $query->where(function ($sub) {
                    $sub->where('type', '!=', 'product')
                        ->where('type', '!=', 'catalogue_download')
                        ->orWhereNull('type');
                });
            })
            ->latest()
            ->paginate(
                $this->pagerecords,
                ['*'],
                'page',
                $page
            )
            ->appends(['type' => $type]);

        return view(
            $this->prefix . $this->folder . 'index',
            compact('rows', 'type')
        );
    }

    // DETAILS
    public function details(string $uuid)
    {
        $row = Enquiry::with([
                'user',
                'products.product'
            ])
            ->where('uuid', $uuid)
            ->first();

        if (!$row) {

            return redirect()
                ->route('admin.enquiries.index')
                ->with('error', 'Enquiry not found.');
        }

        // MARK AS READ
        if (!$row->is_read) {

            $row->update([
                'is_read' => 1
            ]);
        }

// dd($row);
        return view(
            $this->prefix . $this->folder . 'details',
            compact('row')
        );
    }

    // DELETE
    public function destroy(string $uuid): RedirectResponse
    {
        try {

            $row = Enquiry::where(
                'uuid',
                $uuid
            )->first();

            if (!$row) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Record not found.'
                    );
            }

            $row->delete();

            return redirect()
                ->back()
                ->with(
                    'success',
                    'Record deleted successfully.'
                );

        } catch (\Throwable $e) {

            Log::error('Enquiry delete failed', [
                'uuid'  => $uuid,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Something went wrong.'
                );
        }
    }

    // TOGGLE READ STATUS
    public function togglestatus(string $uuid)
    {
        try {

            $row = Enquiry::where(
                'uuid',
                $uuid
            )->firstOrFail();

            $row->is_read = !$row->is_read;

            $row->save();

            return response()->json([
                'success' => true,
                'status'  => $row->is_read
            ]);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Enquiry not found'
            ], 404);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Status update failed'
            ], 500);
        }
    }
}