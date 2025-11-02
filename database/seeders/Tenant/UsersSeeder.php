<?php

namespace Database\Seeders\Tenant;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run($tenantId): void
    {
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return;
        }

        // Additional Users
        $additionalUsers = [
            ['name' => 'Manager User', 'email' => 'manager@' . $tenant->subdomain . '.com', 'role' => 'Manager'],
            ['name' => 'Employee User', 'email' => 'employee@' . $tenant->subdomain . '.com', 'role' => 'Employee'],
        ];

        foreach ($additionalUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'tenant_id' => $tenantId,
                    'password' => Hash::make('123123123'),
                ]
            );
            $user->assignRole($userData['role']);
        }
    }
}
