<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Builder;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $tenantId = session('tenant_id');

        if ($tenantId) {
            $builder->where($model->getTable() . '.tenant_id', session('tenant_id'));
        }
    }
}
