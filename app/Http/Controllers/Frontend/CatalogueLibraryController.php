<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryMail;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CatalogueLibraryController extends Controller
{
    // Static catalogue list — add new catalogues here
    private function catalogues(): array
    {
        return [
            // Nicon catalogue commented out
            // [
            // 'uuid'      => 'nicon-main-catalogue',
            // 'title'     => 'Nicon Main Catalogue',
            // 'thumbnail' => null,
            // 'file'      => 'nicon-catalogue.pdf',
            // ],
        ];
    }

    private function findCatalogue(string $uuid): ?array
    {
        foreach ($this->catalogues() as $catalogue) {
            if ($catalogue['uuid'] === $uuid) {
                return $catalogue;
            }
        }

        return null;
    }

    // Listing page
    public function index()
    {
        $catalogues = $this->catalogues();

        return view('frontend.catalogue-library.index', compact('catalogues'));
    }

    // PDF.js viewer page (free to open, no form required)
    public function view(string $uuid)
    {
        $catalogue = $this->findCatalogue($uuid);

        abort_if(!$catalogue, 404);

        return view('frontend.catalogue-library.viewer', compact('catalogue'));
    }

    // Raw PDF stream, used internally by the viewer
    public function file(string $uuid)
    {
        $catalogue = $this->findCatalogue($uuid);

        abort_if(!$catalogue, 404);

        return response()->file(
            public_path($catalogue['file']),
            [
                'Content-Type'  => 'application/pdf',
                'Cache-Control' => 'public, max-age=604800',
            ]
        );
    }

    // Direct download: no form, no lead captured — used when the gate script is disabled
    public function directDownload(string $uuid)
    {
        $catalogue = $this->findCatalogue($uuid);

        abort_if(!$catalogue, 404);

        return response()->download(
            public_path($catalogue['file']),
            $catalogue['title'] . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    // Gated download: save lead, then deliver the file
    public function download(Request $request, string $uuid)
    {
        $catalogue = $this->findCatalogue($uuid);

        abort_if(!$catalogue, 404);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        $enquiry = Enquiry::create([
            'uuid'    => Str::uuid()->toString(),
            'type'    => 'catalogue_download',
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'],
            'subject' => 'Catalogue Download: ' . $catalogue['title'],
            'message' => $validated['notes'] ?? null,
        ]);

        // A mail failure should not block the download.
        try {

            Mail::to(config('constants.EMAIL.send'))
                ->send(new EnquiryMail($enquiry));
        } catch (\Exception $mailException) {

            report($mailException);
        }

        return response()->download(
            public_path($catalogue['file']),
            $catalogue['title'] . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}
