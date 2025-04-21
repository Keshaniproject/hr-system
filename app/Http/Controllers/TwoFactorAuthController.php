<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TwoFactorAuthController extends Controller
{
    public function showVerifyForm()
    {
        return view('auth.2fa_verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        // Retrieve the user from the session
        $userId = session('2fa:user:id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['error' => 'Session expired. Please login again.']);
        }

    
        $user = User::where('id', $userId)->first();

        if (!$user || !$user->verifyOtp($request->otp)) {
            // Redirect back with an error message
            return redirect()->back()->withErrors(['otp' => 'Invalid OTP code.']);
        }

        // OTP verified successfully
        session()->forget('otp');
        Auth::login($user);  // Use the user model here

        // Redirect based on user role
        return $this->redirectUserBasedOnRole($user);
    }



    private function redirectUserBasedOnRole($user)
    {
        return match ($user->type) {
            0 => redirect()->intended(route('admin.category')),
            // 0 => redirect()->intended(route('user.category')),
        // default => redirect()->intended(route('admin.category')),
        };
    }

}