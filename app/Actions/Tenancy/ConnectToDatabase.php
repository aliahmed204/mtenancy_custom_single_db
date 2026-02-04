<?php

namespace App\Actions\Tenancy;

use Illuminate\Support\Facades\DB;

class ConnectToDatabase
{
    public function execute($tenant): void
    {
        // Set the database connection dynamically based on tenant
        config(['database.connections.tenant.database' => $tenant->database]);

        // Reconnect to the tenant database
        DB::purge('tenant');
        DB::reconnect('tenant');

        // Optionally, set the default connection to tenant
        DB::setDefaultConnection('tenant');
        // or in config: config(['database.default' => 'tenant']);
    }
}
