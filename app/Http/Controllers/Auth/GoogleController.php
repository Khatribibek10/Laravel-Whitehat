<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\GoogleUser;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        if (session('access_token')) {
            return redirect()->route('project');
        }
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            
            $finduser = GoogleUser::where('google_email', $user->email)->first();
            
            if($finduser){
                session(['access_token' => $user->token]);
            }else{
                $newUser = GoogleUser::create([
                    'fullname' => $user->name,
                    'google_email' => $user->email,
                ]);
                session(['access_token' => $user->token]);
            }
            return redirect()->route('project');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Authentication failed');
        }
    }

    public function logout()
    {
        session()->forget('access_token');
        return redirect()->route('home');
    }
}
