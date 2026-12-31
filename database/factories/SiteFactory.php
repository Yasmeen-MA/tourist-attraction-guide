<?php

namespace Database\Factories;

use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteFactory extends Factory
{
    protected $model = Site::class;

    public function definition(): array
    {
        $governorates = [
            'north' => ['إربد', 'جرش', 'عجلون', 'المفرق'],
            'middle' => ['عمان', 'الزرقاء', 'البلقاء', 'مادبا'],
            'south' => ['الكرك', 'الطفيلة', 'معان', 'العقبة'],
        ];

        $region = fake()->randomElement(array_keys($governorates));
        $type = fake()->randomElement(['natural', 'historical', 'therapeutic']);

        return [
            'name' => 'موقع سياحي ' . fake()->unique()->numberBetween(1, 10000),
            'region' => $region,
            'type' => $type,
            'governorate' => fake()->randomElement($governorates[$region]),
            'image' => $type . '.jpg',
            'description' => 'موقع سياحي تجريبي في الأردن.',
        ];
    }
}
