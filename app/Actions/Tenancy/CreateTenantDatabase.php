<?php

namespace App\Actions\Tenancy;

use Illuminate\Support\Facades\DB;

class CreateTenantDatabase
{
    public function execute(string $databaseName): void
    {
        DB::statement("CREATE DATABASE `$databaseName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
}
