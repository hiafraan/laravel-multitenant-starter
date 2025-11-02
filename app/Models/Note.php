<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'title',
        'content',
    ];

    protected static function booted()
    {
        // Automatically apply tenant filter to all queries
        static::addGlobalScope(new TenantScope);


        // Automatically set tenant_id when creating a new record
        static::creating(function ($model) {
            if (session()->has('tenant_id')) {
                $model->tenant_id = session('tenant_id');
            }
        });
    }
}
