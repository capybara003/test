<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\TwoFactorCodeMail;

class TwoFactorController extends Controller
{
    public function enable(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = Auth::user();

        $cachedCode = Cache::get("2fa_code_{$user->id}");

        if (strcmp($request->code, $cachedCode) === 0) {
            $user->two_factor_enabled = true;
            $user->save();
            session(['2fa_passed' => true]);
            Cache::forget("2fa_code_{$user->id}");
            return redirect()->route('profile.edit')->with('success', '2FA Enabled successfully');
        }

        return back()->withErrors(['code' => 'Wrong code provided']);
    }

    public function showVerifyForm()
    {
        return view('auth.2fa-verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = Auth::user();

        $cachedCode = Cache::get("2fa_code_{$user->id}");

        if ($request->code == $cachedCode) {
            session(['2fa_passed' => true]);
            Cache::forget("2fa_code_{$user->id}");

            return redirect()->intended('/dashboard');
        }


        return back()->withErrors(['code' => 'Wrong code provided']);
    }

    public function disabled(Request $request)
    {
        $user = Auth::user();
        $user->two_factor_enabled = false;
        $user->save();

        // Clear any cached 2FA codes
        Cache::forget("2fa_code_{$user->id}");

        return redirect()->route('profile.edit')->with('success', '2FA Disabled successfully');
    }


    //Ajax method to send 2FA code
    // This method should send a code to the user's email or phone
    public function sendCode(Request $request)
    {
        $user = Auth::user();

        //Generate a new code
        $code = rand(100000, 999999);

        //Save into cache
        Cache::put('2fa_code_' . $user->id, $code, 300); // Store for 5 minutes

        //Send the code via email
        Mail::to($user->email)->send(new TwoFactorCodeMail($code));

        return response()->json(['message' => '2FA code sent successfully']);
    }
}
