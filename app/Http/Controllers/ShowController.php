<?php

namespace App\Http\Controllers;
use App\Models\Site;

use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function show($id)
    {
       $site = Site::find($id);

        // Send the selected site to the view
        return view('sites.show', compact('site'));
    }
}
