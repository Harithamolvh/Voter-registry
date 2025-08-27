<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Log specific activities
        if (Auth::check()) {
            $route = $request->route();
            
            if ($route) {
                $routeName = $route->getName();
                $method = $request->method();
                
                // Define routes to log
                $loggableRoutes = [
                    'voters.store' => 'voter_registration',
                    'voters.update' => 'voter_update',
                    'voters.destroy' => 'voter_deletion',
                    'dashboard' => 'dashboard_visit',
                ];

                if (isset($loggableRoutes[$routeName])) {
                    ActivityLog::logActivity(
                        Auth::id(),
                        $loggableRoutes[$routeName],
                        [
                            'route' => $routeName,
                            'method' => $method,
                            'url' => $request->fullUrl()
                        ]
                    );
                }
            }
        }

        return $response;
    }
}
