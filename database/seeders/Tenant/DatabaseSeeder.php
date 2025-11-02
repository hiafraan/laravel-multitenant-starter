<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run($tenantId): void
    {
        $this->callWith(TenantSeeder::class, ['tenantId' => $tenantId]);
        $this->callWith(UsersSeeder::class, ['tenantId' => $tenantId]);
        $this->callWith(SubscriptionsSeeder::class, ['tenantId' => $tenantId]);
        $this->callWith(NotesSeeder::class, ['tenantId' => $tenantId]);
    }
}
