<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CheckPasswordAge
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
        $user = Auth::user();
        // Check if user is logged in

        // Log::info("Checking password days log:",[$user] );
        if ($user) {
            // Get the date the password was last updated
            // $passwordUpdatedAt = $user->password_changed_at ?? $user->created_at; // Fallback to account creation date if not set
            $passwordUpdatedAt = $user->password_changed_at ?? ''; // Fallback to account creation date if not set

            // Check if the password is older than 30 days
            // if (Carbon::parse($passwordUpdatedAt)->diffInDays(Carbon::now()) >= 90  || empty($passwordUpdatedAt)) {
            //     // Redirect to the change password page
            //     if (empty($passwordUpdatedAt)) {
            //         $passworMsg = 'Your login first. For your security, please update it to continue using your account.';
            //     } else {
            //         $passworMsg = 'Your password is older than 30 days. For your security, please update it to continue using your account.';
            //     }

            //     return redirect()->route('user.changePassword', $user->uuid)->with('warning',  $passworMsg);
            // }
        }

        return $next($request);
    }
}
