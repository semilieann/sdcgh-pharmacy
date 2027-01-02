<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Only staff accounts that an admin has given a role may enter
            if (Auth::user()->roles()->exists()) {
                return $next($request);
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'This account has no staff access. Please contact the administrator.');
        }
        return redirect()->route('login')->with('error', 'You are not logged in');
    }
}




//         if (Auth::check()) {
//             if (Auth::user()->type == 'Admin') {
//                 return $next($request);
//             } else {
//                 Auth::logout();
//                 return redirect()->route('login')->with('error', 'You are not an Admin');
//             }
//         } else {
//             return redirect()->route('login')->with('error', 'You are not logged in');
//         }
//     }
// }
