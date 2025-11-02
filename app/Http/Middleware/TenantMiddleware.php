<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $subdomain = $request->route('tenant');
        $tenant = Tenant::where('subdomain', $subdomain)->first();
        if (!$tenant) abort(404, 'Tenant not found');

        if (Auth::check()) {
            $userTenant = Auth::user()->tenant;
            $mainDomain = env('APP_MAIN_DOMAIN');
            $scheme = request()->getScheme();

            if ($userTenant && $userTenant->id !== $tenant->id) {

                $redirectUrl = "{$scheme}://{$userTenant->subdomain}.{$mainDomain}/dashboard";
                return redirect()->away($redirectUrl);
            }
        }

        // Remove 'tenant' from route parameters
        $request->route()->forgetParameter('tenant');

        // Set default tenant for URL generation
        URL::defaults([
            'tenant' => $tenant->subdomain
        ]);

        return $next($request);
    }
}
