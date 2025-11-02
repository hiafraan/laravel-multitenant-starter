<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed global data
        $this->call(\Database\Seeders\Global\DatabaseSeeder::class);

        // Define tenants
        $tenants = [
            ['name' => 'Acme Corp', 'subdomain' => 'acme'],
            ['name' => 'Beta Inc', 'subdomain' => 'beta'],
        ];

        foreach ($tenants as $t) {
            $tenant = Tenant::firstOrCreate(
                ['subdomain' => $t['subdomain']],
                ['name' => $t['name']]
            );

            // Run all tenant seeders for this tenant
            $this->callWith(\Database\Seeders\Tenant\DatabaseSeeder::class, ['tenantId' => $tenant->id]);
        }
    }
}
