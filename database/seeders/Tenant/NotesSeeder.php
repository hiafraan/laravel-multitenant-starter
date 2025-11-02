<?php

namespace Database\Seeders\Tenant;

use App\Models\Note;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class NotesSeeder extends Seeder
{
    public function run($tenantId): void
    {
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return;
        }

        Note::firstOrCreate(
            ['tenant_id' => $tenantId, 'title' => 'Welcome Note'],
            ['content' => "Welcome to " . $tenant->name . "\nWe're excited to have you on board! This is your first note in the system. Feel free to explore all the features available to you."]
        );
    }
}
