<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $dataController = new InformationController();
        $allData = $dataController->info();

        $sites = $allData['sites'];

        if ($request->filled('region')) {
            $sites = array_filter($sites, function ($site) use ($request) {
                return $site['region'] === $request->region;
            });
        }

        if ($request->filled('type')) {
            $sites = array_filter($sites, function ($site) use ($request) {
                return $site['type'] === $request->type;
            });
        }

        return view('sites.index', [
            'sites' => array_values($sites),
            'selectedRegion' => $request->region,
            'selectedType' => $request->type,
        ]);
    }
}
