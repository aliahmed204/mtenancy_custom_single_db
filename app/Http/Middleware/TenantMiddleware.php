<?php

namespace App\Http\Middleware;

use App\Actions\Tenancy\ConnectToDatabase;
use App\Actions\Tenancy\CreateTenantDatabase;
use App\Actions\Tenancy\MiggrateToDatabase;
use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
        127.0.0.1       mtenancy.test
        127.0.0.1       team-x.mtenancy.test
        127.0.0.1       team-y.mtenancy.test
        127.0.0.1       team-z.mtenancy.test
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // check for tenant in subdomain
        $subdomain = $request->getHost();

        if ($subdomain && $subdomain !== config('app.main_domain')) {
            $tenant = Tenant::where('subdomain', $subdomain)->first();
            
            if (! $tenant) {
                // Handle case where tenant is not found
                abort(404, 'Tenant not found');
            } 

            // عشان مش كل مرة يعمل اتصال بقاعدة البيانات لو هو متصل بالفعل
            if (config('database.connections.tenant.database' ) !== $tenant->database) {
                app(ConnectToDatabase::class)->execute($tenant);
                app(MiggrateToDatabase::class)->execute();
            }
            
        }

        return $next($request);
    }
}
