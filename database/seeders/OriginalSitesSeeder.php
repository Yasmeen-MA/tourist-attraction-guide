<?php

namespace Database\Seeders;

use App\Models\Site;
use App\Http\Controllers\InformationController;
use Illuminate\Database\Seeder;

class OriginalSitesSeeder extends Seeder
{
    public function run(): void
    {
        $data = (new InformationController())->info();

        foreach ($data['sites'] as $site) {
            Site::updateOrCreate(
                ['name' => $site['name']],
                [
                    'region' => $site['region'],
                    'type' => $site['type'],
                    'governorate' => $site['governorate'],
                    'image' => $site['image'],
                    'description' => $site['description'],
                ]
            );
        }
    }
}
