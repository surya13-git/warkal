<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InfoController extends Controller
{
    /**
     * Show the store information page.
     */
    public function __invoke(): View
    {
        return view('pages.info');
    }
}
