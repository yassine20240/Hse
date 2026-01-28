<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

 
 
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     return $next($request);
    // }
// app/Http/Middleware/AdminPassword.php

public function handle($request, Closure $next)
{
    if (!$request->session()->get('admin_authenticated')) {
        return redirect()->route('admin.login');
    }
    return $next($request);
}

 


 

 
// public function handle(Request $request, Closure $next): Response
// {
    // $key = $request->header('X-ADMIN-KEY') ?? $request->query('key') ?? session('admin_key');

    // if ($key === env('ADMIN_KEY')) {     
    //     session(['admin_key' => $key]);
    //     return $next($request);
    // } 

    // abort(403, 'Unauthorized');
// }



}
