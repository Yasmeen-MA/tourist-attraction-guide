<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function show($id)
    {
        // Get all information
        $informationController = new InformationController();
        $allData = $informationController->info();

        // Get all tourist sites
        $sites = $allData['sites'];

        // Find the selected site by ID
        $site = collect($sites)->firstWhere('id', (int) $id);

        // Send the selected site to the view
        return view('sites.show', compact('site'));
    }
}
