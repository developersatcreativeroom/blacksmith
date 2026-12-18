<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    //Index function 
    public function index()
{
    abort_unless(file_exists(public_path('nicon-catalogue.pdf')), 404);

    return response()->file(
        public_path('nicon-catalogue.pdf'),
        [
            'Content-Type'  => 'application/pdf',
            'Cache-Control' => 'public, max-age=604800',
        ]
    );
}


// Viewer page function
public function view()
{
    return view('frontend.catalogue-viewer');
}


// Download Function
public function download()
{
    $filePath = public_path('nicon-catalogue.pdf');

    if (!file_exists($filePath)) {

        abort(404, 'File not found');

    }

    return response()->download(
        $filePath,
        'nicon-catalogue.pdf',
        [
            'Content-Type' => 'application/pdf',
        ]
    );
}

}
