<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use App\Models\Subscription;
use App\Models\Plan;

class SubscriptionsSeeder extends Seeder
{
    public function run($tenantId): void
    {
        $plan = Plan::where('name', 'Pro')->first();

        if ($plan) {
            Subscription::firstOrCreate(
                ['tenant_id' => $tenantId],
                [
                    'plan_id' => $plan->id,
                    'start_date' => now(),
                    'end_date' => now()->addDays($plan->duration_days),
                    'status' => 'active'
                ]
            );
        }
    }
}
