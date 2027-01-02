<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle(Request $request)
    {
        if ($request->previous_url) {
            session(['previous_url' => $request->previous_url]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();

            $findUser = User::where('google_id', $user->id)->first();
            if ($findUser) {
                Auth::login($findUser);
            } else {
                $findUserEmail = User::where('email', $user->email)->first();
                if ($findUserEmail) {
                    $findUserEmail->update([
                        'google_id' => $user->id,
                    ]);
                    $newUser = $findUserEmail;
                } else {
                    // Staff accounts are created by an admin, never by public sign-in
                    return redirect()->route('login')->with('error', 'No account found for this email. Please ask the administrator to create one.');
                }
                Auth::login($newUser);
            }

            if (auth()->user()->is_suspended == 1) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Your account is temporarily suspended');
            }

            $authController = new AuthController();
            $authController->saveTrustedDevice();

            if (session('previous_url')) {
                $url = session('previous_url');
                session()->forget('previous_url');

                return redirect($url);
            }
            return redirect('/');
        } catch (Exception $e) {
            // return $e->getMessage();
            return back()->with('error', 'Something went wrong');
        }
    }
}
