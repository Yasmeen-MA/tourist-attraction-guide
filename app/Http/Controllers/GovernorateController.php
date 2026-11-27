<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GovernorateController extends Controller
{
    public function index(Request $request)
    {
        $dataController = new InformationController();
        $allData = $dataController->info();
        $sites = $allData['sites'];

        $governorates = array_unique(
            array_column($sites, 'governorate')
        );

        $selectedGovernorate = $request->input('governorate');

        if ($request->filled('governorate')) {
            $sites = array_filter($sites, function ($site) use ($selectedGovernorate) {
                return $site['governorate'] === $selectedGovernorate;
            });
        }

        return view('governorates.index', [
            'sites' => array_values($sites),
            'governorates' => $governorates,
            'selectedGovernorate' => $selectedGovernorate
        ]);
    }
}