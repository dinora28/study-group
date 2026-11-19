<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function gallery()
    {
        $images = collect(File::files(public_path('images/gallery')))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
            ->map(fn ($file) => asset('images/gallery/' . $file->getFilename()))
            ->values();

        return view('pages.gallery', compact('images'));
    }

    public function contacts()
    {
        return view('pages.contacts');
    }

    public function faq()
    {
        return view('pages.faq');
    }
}
