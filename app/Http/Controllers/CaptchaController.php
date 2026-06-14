<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mews\Captcha\Facades\Captcha;
use Illuminate\Support\Facades\Validator;

class CaptchaController extends Controller
{
    public function showCaptcha($config)
    {
        if (config('captcha.disable')) {
            abort(404); // Handle the case where CAPTCHA is disabled
        }

        return Captcha::create($config)->response();
    }



    public function validateCaptcha(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'captcha' => 'required|captcha',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false], 400);
        }

        return response()->json(['success' => true], 200);
    }
}
