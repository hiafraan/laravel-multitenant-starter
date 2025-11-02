<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TenantSeeder extends Seeder
{
    public function run($tenantId): void
    {
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return;
        }

        // --- Create main Admin User for this tenant ---
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@' . $tenant->subdomain . '.com'],
            [
                'name' => $tenant->name . ' Admin',
                'password' => Hash::make('123123123'),
                'tenant_id' => $tenant->id,
            ]
        );
        $adminUser->assignRole('Admin');

        // Link admin as tenant owner
        $tenant->update(['main_user_id' => $adminUser->id]);
    }
}
