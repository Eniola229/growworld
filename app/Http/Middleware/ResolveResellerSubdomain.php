<?php

namespace App\Http\Middleware;

use App\Models\Reseller;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class ResolveResellerSubdomain
{
    public function handle(Request $request, Closure $next)
    {
        $host       = strtolower(str_replace(':8000', '', $request->getHost()));
        $baseDomain = strtolower(config('app.base_domain', 'growworld.shop'));

        // On localhost, the main domain or www, skip reseller resolution entirely
        if ($host === 'localhost' || $host === $baseDomain || $host === 'www.' . $baseDomain) {
            return $next($request);
        }

        $reseller = null;

        // Subdomain: acme.growworld.shop
        if (str_ends_with($host, '.' . $baseDomain)) {
            $subdomain = substr($host, 0, -strlen('.' . $baseDomain));
            $reseller  = Reseller::where('subdomain', $subdomain)
                             ->where('status', 'active')
                             ->first();
        } else {
            // Fully custom domain: panel.acme.ng
            $reseller = Reseller::where('custom_domain', $host)
                             ->where('status', 'active')
                             ->first();
        }

        if ($reseller) {
            app()->instance('current_reseller', $reseller);
            View::share('currentReseller', $reseller);
            $request->attributes->set('reseller', $reseller);

            // Automatically inject {subdomain} into every route() call
            URL::defaults(['subdomain' => $reseller->subdomain]);
        }

        return $next($request);
    }
}