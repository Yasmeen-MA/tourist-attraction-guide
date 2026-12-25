<?php

namespace App\Http\Controllers;

use App\Models\Site;

class ShowController extends Controller
{
    public function show(Site $site)
    {
        return view('sites.show', compact('site'));
    }
}