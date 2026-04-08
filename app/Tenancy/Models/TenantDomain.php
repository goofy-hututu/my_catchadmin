<?php

namespace App\Tenancy\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantDomain extends Model
{
    protected $table = 'tenant_domains';

    protected $fillable = [
        'tenant_id',
        'domain',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function getConnectionName(): ?string
    {
        return (string) config('tenancy.central_connection');
    }
}
