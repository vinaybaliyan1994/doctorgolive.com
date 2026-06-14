<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Checksession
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


        $uriSegments = request()->segments();
        $systemRolesArray = $request->session()->get('system_roles');
        $message = 'You do not have permission to access this page. Kindly contact to administrator.';
        if ($request->session()->get('id') == "") {
            Auth::logout();
            return redirect('/admin/dashboard');
        }
        if (isset($systemRolesArray[$uriSegments[1]])) {
            $permission = $systemRolesArray[$uriSegments[1]];
            if ($permission == 5) {
                return $next($request);
            } elseif ($permission == 4) {
                if (isset($uriSegments[2])) {
                    if ($uriSegments[2] == 'list' || $uriSegments[2] == 'add' || $uriSegments[2] == 'edit' || $uriSegments[1] == 'dashboard') {
                        return $next($request);
                    } else {
                        return messageFlash('error',$message);
                    }
                } else {
                    return $next($request);
                }
            } elseif ($permission == 3) {
                if (isset($uriSegments[2])) {
                    if ($uriSegments[2] == 'list' || $uriSegments[2] == 'add' || $uriSegments[1] == 'dashboard') {
                        return $next($request);
                    } else {
                        return messageFlash('error',$message);
                    }
                } else {
                    return $next($request);
                }
            } elseif ($permission == 2) {
                if (isset($uriSegments[2])) {
                    if ($uriSegments[2] == 'list' || $uriSegments[2] == 'edit' || $uriSegments[1] == 'dashboard') {
                        return $next($request);
                    } else {
                       return messageFlash('error',$message);
                    }
                } else {
                    return $next($request);
                }
            } elseif ($permission == 1) {
                if (isset($uriSegments[2])) {
                    if ($uriSegments[2] == 'list' || $uriSegments[1] == 'dashboard') {
                        return $next($request);
                    } else {
                       return messageFlash('error',$message);
                    }
                } else {
                    return $next($request);
                }
            } else {
                // dd($uriSegments);
                if ($uriSegments[2] == 'dashboard') {
                    return $next($request);
                } else {
                   return messageFlash('error',$message);
                }
            }
        } else {
            if ($uriSegments[1] == 'dashboard') {
                return $next($request);
            } else {
                // Auth::logout();
                // Session::flush();
               return messageFlash('error',$message);
            }
        }
        // return $next($request);
    }
}
