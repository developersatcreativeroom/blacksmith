<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class MaintenanceController extends Controller
{
    private $prefix = 'admin.';
    private $folder = 'maintenance.';

    // Manage page
    public function index()
    {
        $storageLinked = File::exists(public_path('storage'));

        return view(
            $this->prefix . $this->folder . 'index',
            compact('storageLinked')
        );
    }

    // php artisan storage:link
    public function storageLink()
    {
        try {

            Artisan::call('storage:link');

            return redirect()
                ->back()
                ->with('success', 'Storage link created successfully.');

        } catch (\Throwable $e) {

            Log::error('Storage link failed', [
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Storage link failed: ' . $e->getMessage());
        }
    }

    // php artisan optimize:clear (config, route, view, cache)
    public function clearCache()
    {
        try {

            Artisan::call('optimize:clear');

            return redirect()
                ->back()
                ->with('success', 'Application cache cleared successfully.');

        } catch (\Throwable $e) {

            Log::error('Cache clear failed', [
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Cache clear failed: ' . $e->getMessage());
        }
    }
}
