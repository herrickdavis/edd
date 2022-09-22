<?php

namespace App\Http\Middleware;

use Closure;

class CheckLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $lenguaje = $_SERVER["HTTP_ACCEPT_LANGUAGE"];
        if (strpos($lenguaje,'pt') === True) {
            app()->setLocale('pt');
        } else {
            app()->setLocale('es');
        }
        return $next($request);
    }
}
