<?php

namespace Database\Seeders\Global;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlansTableSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'Basic', 'price' => 19.99, 'duration_days' => 30],
            ['name' => 'Pro', 'price' => 49.99, 'duration_days' => 30],
            ['name' => 'Enterprise', 'price' => 99.99, 'duration_days' => 30],
        ];

        foreach ($plans as $planData) {
            Plan::firstOrCreate(['name' => $planData['name']], $planData);
        }
    }
}
