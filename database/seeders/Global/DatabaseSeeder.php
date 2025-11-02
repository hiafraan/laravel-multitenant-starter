<?php

namespace Database\Seeders\Global;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(PlansTableSeeder::class);
    }
}
