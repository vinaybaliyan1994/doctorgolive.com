<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AuthStatusController extends Controller
{
    /**
     * Check if the user is authenticated.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function check()
    {
        return response()->json([
            'authenticated' => auth()->check()
        ]);
    }
}
