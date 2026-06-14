<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Foundation\Auth\AuthenticatesUsers;



class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function getOTP(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'login' => 'required',
            'password' => 'required',
            'captcha' => 'required|captcha',
        ]);

        // Check the rate limit
        // $rateLimitResponse = $this->loginRateLimit($request);
        // if ($rateLimitResponse) {
        //     return $rateLimitResponse; // Return the response if rate limit is exceeded
        // }

        $user = User::where('email', $request->login)
            ->orWhere('user_name', $request->login)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $otp = "123456";  // Generate OTP
            //$otp = rand(111111, 999999);  // Generate OTP
            $expiresAt = Carbon::now()->addMinutes(30); // Set expiry to 30 minutes
           // $this->otpSend($otp);
            $response = User::where('uuid', $user->uuid)->update([
                'otp' => $otp,
                'expires_at' => $expiresAt,
            ]);

            return response()->json(['success' => true, 'message' => 'OTP has been sent']);
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }
    }

    public function resendOTP(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        // Check the rate limit
        // $rateLimitResponse = $this->loginRateLimit($request);
        // if ($rateLimitResponse) {
        //     return $rateLimitResponse; // Return the response if rate limit is exceeded
        // }

        $user = User::Where('email', $request->login)
            ->orWhere('user_name', $request->login)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $otp = "123456";  // Generate OTP
           // $otp = rand(111111, 999999);  // Generate OTP
            $expiresAt = Carbon::now()->addMinutes(30); // Set expiry to 30 minutes
           // $this->otpSend($otp);
            $response = User::where('uuid', $user->uuid)->update([
                'otp' => $otp,
                'expires_at' => $expiresAt,
            ]);

            return response()->json(['success' => true, 'message' => 'OTP has been sent']);
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }
    }
    public function loginRateLimit($request)
    {
        // Define a unique key for the rate limiter based on user IP address
        $key = 'otp-requests:' . $request->ip();

        // Check if the user has exceeded the rate limit (5 attempts in 10 minutes)
        if (RateLimiter::remaining($key, 5) === 0) {
            // If the rate limit is exceeded, calculate the remaining lockout time
            $lockoutTime = RateLimiter::availableIn($key); // Time remaining in seconds
            $minutes = floor($lockoutTime / 60);
            $seconds = $lockoutTime % 60;

            // Return response with the time left for the user to try again
            return response()->json([
                'success' => false,
                'message' => "Too many OTP requests. Please try again in $minutes minutes and $seconds seconds."
            ], 429);
        }

        // Allow the request to proceed if the rate limit is not exceeded
        RateLimiter::hit($key, 600); // Reset the rate limiter after 10 minutes (600 seconds)
    }

    public function otpSend($otp)
    {
        //mail
        Mail::send(
            'admin.pages.mail.otp', // Blade template name
            [
                'otp' => $otp,
            ],

            function ($message) use ($otp) {
                $recipientEmail = ['munnapatel.be@gmail.com', '16vinay16kumar@gmail.com']; // Single recipient email

                $message->from('vinays.genie@gmail.com', env('APP_NAME')); // Include a name for the sender
                $message->to($recipientEmail)
                    ->subject('MITR - Your OTP Code'); // Professional subject line
            }
        );
    }
}

