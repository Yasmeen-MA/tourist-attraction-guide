<?php

namespace App\Http\Controllers;

use App\Models\Site;

class ShowController extends Controller
{
    public function show($id)
    {
        $site = Site::findOrFail($id);

        return view('sites.show', compact('site'));
    }
}
