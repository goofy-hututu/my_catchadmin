<?php

namespace App\Tenancy;

use App\Tenancy\Models\Tenant;
use App\Tenancy\Models\TenantDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TenancyManager
{
    protected ?Tenant $tenant = null;

    public function initializeFromRequest(Request $request): bool
    {
        $domainHeader = (string) config('tenancy.identification.domain_header', 'X-Tenant-Domain');
        $idHeader = (string) config('tenancy.identification.id_header', 'X-Tenant-Id');

        $requestDomain = $request->header($domainHeader, $request->getHost());
        $tenantId = $request->header($idHeader);

        if ($tenantId) {
            $tenant = Tenant::query()->whereKey($tenantId)->where('status', true)->first();

            if (! $tenant) {
                return false;
            }

            $this->initialize($tenant);

            return true;
        }

        if ($this->isCentralDomain($requestDomain)) {
            $this->end();

            return true;
        }

        $domain = TenantDomain::query()
            ->with('tenant')
            ->where('domain', $requestDomain)
            ->first();

        if (! $domain || ! $domain->tenant || ! $domain->tenant->status) {
            return false;
        }

        $this->initialize($domain->tenant);

        return true;
    }

    public function initialize(Tenant $tenant): void
    {
        $templateName = (string) config('tenancy.tenant_connection_template', 'tenant_connection');
        $runtimeName = (string) config('tenancy.tenant_runtime_connection', 'tenant');
        $template = config("database.connections.$templateName");

        if (! is_array($template)) {
            throw new InvalidArgumentException("Tenant connection template [$templateName] not found.");
        }

        $tenantConfig = array_merge($template, [
            'host' => $tenant->db_host ?: ($template['host'] ?? '127.0.0.1'),
            'port' => $tenant->db_port ?: ($template['port'] ?? '3306'),
            'database' => $tenant->db_database,
            'username' => $tenant->db_username,
            'password' => $tenant->db_password,
            'prefix' => $tenant->db_prefix ?? ($template['prefix'] ?? ''),
        ]);

        config([
            "database.connections.$runtimeName" => $tenantConfig,
            'database.default' => $runtimeName,
        ]);

        DB::purge($runtimeName);
        DB::connection($runtimeName)->getPdo();

        $this->tenant = $tenant;
        app()->instance('tenant', $tenant);
        app()->instance(Tenant::class, $tenant);
    }

    public function end(): void
    {
        $runtimeName = (string) config('tenancy.tenant_runtime_connection', 'tenant');
        $centralConnection = (string) config('tenancy.central_connection', env('DB_CONNECTION', 'mysql'));

        DB::purge($runtimeName);
        config(['database.default' => $centralConnection]);

        $this->tenant = null;

        if (app()->bound('tenant')) {
            app()->forgetInstance('tenant');
        }
    }

    public function tenant(): ?Tenant
    {
        return $this->tenant;
    }

    public function isCentralDomain(string $domain): bool
    {
        $centralDomains = config('tenancy.central_domains', []);

        return in_array($domain, $centralDomains, true);
    }
}
