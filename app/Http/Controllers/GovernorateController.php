<?php

namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\Http\Request;

class GovernorateController extends Controller
{
    public function index(Request $request)
    {
        $governorates = Site::distinct()
            ->pluck('governorate')
            ->toArray();

        $selectedGovernorate = $request->input('governorate');

        $query = Site::query();

        if ($request->filled('governorate')) {
            $query->where('governorate', $selectedGovernorate);
        }

        $sites = $query->get()->toArray();

        return view('governorates.index', [
            'sites' => $sites,
            'governorates' => $governorates,
            'selectedGovernorate' => $selectedGovernorate
        ]);
    }
}