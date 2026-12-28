<?php

namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $query = Site::query();

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $sites = $query->get();

        return view('sites.index', [
            'sites' => $sites,
            'selectedRegion' => $request->region,
            'selectedType' => $request->type,
        ]);
    }
}
