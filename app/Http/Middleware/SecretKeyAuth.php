<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class secretKeyAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('X-SUPER-SECRET-KEY');

        if(!$header){
            return response('Unauthorized', 401);
        }

        if($header !== env('SUPER_SECRET_KEY')){
            return response('Invalid secret',401);
        }

        return $next($request);
    }
}
