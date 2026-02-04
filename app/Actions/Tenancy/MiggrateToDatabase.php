<?php

namespace App\Actions\Tenancy;

use Illuminate\Support\Facades\Artisan;

class MiggrateToDatabase
{
    public function execute()
    {
        Artisan::call('migrate', [
            '--path' => 'database/migrations/tenant',
        ]);
    }
}