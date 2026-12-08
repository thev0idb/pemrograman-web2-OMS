<?php
namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Support\Facades\Auth;

class SetTenantConnection
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        if ($user && $user->tenant_id) {
            Tenant::findOrFail($user->tenant_id)->useConnection();
        }
        return $next($request);
    }
}
