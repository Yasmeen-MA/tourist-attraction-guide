<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Site;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $sites = [
            [
                'id' => 1,
                'name' => 'العقبة (ثغر الأردن الباسم)',
                'region' => 'south',
                'type' => 'natural',
                'governorate' => 'العقبة',
                'image' => 'https://images.pexels.com/photos/17941856/pexels-photo-17941856.jpeg',
                'description' => 'منفذ الأردن البحري الوحيد على البحر الأحمر، جنة للغواصين ومحبي الأنشطة المائية والشواطئ المشمسة.'
            ],
            [
                'id' => 2,
                'name' => 'وادي رم (وادي القمر)',
                'region' => 'south',
                'type' => 'natural',
                'governorate' => 'معان',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTWBM2SGPES1KSg6iHvj3o3WidDea09kwNtMzuNhMH4PmS_O7Gt4Dc9Xdmr&s=10',
                'description' => 'صحراء شاسعة ذات مناظر طبيعية خلابة ومغامرات صحراوية.'
            ],
            [
                'id' => 3,
                'name' => 'البحر الميت',
                'region' => 'middle',
                'type' => 'therapeutic',
                'governorate' => 'البلقاء',
                'image' => 'https://images.pexels.com/photos/7976155/pexels-photo-7976155.jpeg',
                'description' => 'أخفض نقطة على سطح الأرض، مياه غنية بالأملاح العلاجية.'
            ],
            [
                'id' => 4,
                'name' => 'البتراء (المدينة الوردية)',
                'region' => 'south',
                'type' => 'historical',
                'governorate' => 'معان',
                'image' => 'https://plus.unsplash.com/premium_photo-1724754604549-f48d1caab92a?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'description' => 'مدينة أثرية منحوتة في الصخر الوردي وإحدى عجائب الدنيا السبع الجديدة، تجمع بين روعة الهندسة النبطية وجمال الطبيعة الصحراوية.'
            ],
            [
                'id' => 5,
                'name' => 'جرش الأثرية',
                'region' => 'north',
                'type' => 'historical',
                'governorate' => 'جرش',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Oval_plaza_in_Jerash.jpg',
                'description' => 'مدينة أثرية تتميز بالأعمدة والمسارح والمعابد الرومانية.'
            ],
        ];

        foreach ($sites as $site) {
            Site::updateOrCreate(
                ['id' => $site['id']],
                $site
            );
        }
    }
}
