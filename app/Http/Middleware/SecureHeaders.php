<?php

namespace App\Http\Middleware;

use Closure;
use Bepsvpt\SecureHeaders\SecureHeaders as Headers;

class SecureHeaders
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $headers = new Headers();

        // Listes des  headers
        $headers->setStrictTransportSecurity('max-age=63072000; includeSubDomains; preload')
                ->setXContentTypeOptions()
                ->setXFrameOptions('SAMEORIGIN')
                ->setReferrerPolicy('no-referrer-when-downgrade')
                ->setPermissionsPolicy([
                    'geolocation' => '()',
                    'microphone' => '()',
                ])
                ->setContentSecurityPolicy([
                    'default-src' => ["'self'"],
                    'script-src' => ["'self'"],
                    'style-src' => ["'self'", "'unsafe-inline'"],
                    'img-src' => ["'self'"],
                ]);

        
        $headers->apply($response);

        return $response;
    }
}
