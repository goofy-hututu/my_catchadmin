<?php

namespace App\Tenancy\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $table = 'tenants';

    protected $fillable = [
        'name',
        'code',
        'db_host',
        'db_port',
        'db_database',
        'db_username',
        'db_password',
        'db_prefix',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function domains(): HasMany
    {
        return $this->hasMany(TenantDomain::class, 'tenant_id');
    }

    public function getConnectionName(): ?string
    {
        return (string) config('tenancy.central_connection');
    }
}
