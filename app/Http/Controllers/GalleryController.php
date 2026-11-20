<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Show the photo gallery.
     */
    public function __invoke(): View
    {
        return view('pages.gallery', [
            'photos' => Gallery::query()
                ->active()
                ->ordered()
                ->get(),
        ]);
    }
}
