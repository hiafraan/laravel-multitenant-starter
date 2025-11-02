<?php

namespace Database\Seeders\Global;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\PermissionCategory;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // --- Define roles ---
        $roles = ['Admin', 'Manager', 'Employee'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // --- Define permission categories and permissions ---
        $categories = [
            'Roles' => ['view roles', 'create roles', 'edit roles', 'delete roles'],
            'Permissions' => ['view permissions', 'create permissions', 'edit permissions', 'delete permissions'],
            'Permission Categories' => ['view permission categories', 'create permission categories', 'edit permission categories', 'delete permission categories'],
        ];

        foreach ($categories as $categoryName => $permissions) {
            $category = PermissionCategory::firstOrCreate(['name' => $categoryName]);

            foreach ($permissions as $permissionName) {
                $permission = Permission::firstOrCreate([
                    'name' => $permissionName,
                    'permission_category_id' => $category->id,
                ]);

                // Assign all permissions to Admin role
                Role::where('name', 'Admin')->first()->givePermissionTo($permission);
            }
        }
    }
}
