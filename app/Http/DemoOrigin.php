<?php

namespace App\Http;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class DemoOrigin
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $loopback = in_array($request->server->get('REMOTE_ADDR'), ['127.0.0.1', '::1'], true);
        $local = $loopback && !$request->isSecure()
            && in_array($host, ['127.0.0.1', 'localhost', '[::1]'], true);

        if (!$local) {
            abort_unless(
                $loopback && $request->isSecure()
                && preg_match('/\A[a-z0-9-]+\.trycloudflare\.com\z/', $host) === 1,
                403
            );

            config([
                'session.secure' => true,
                'session.http_only' => true,
                'session.same_site' => 'lax',
                'session.domain' => null,
            ]);
        }

        $request->attributes->set('local_demo', $local);

        return $next($request);
    }
}