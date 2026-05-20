<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.pages.admin_login');
    }

    public function login(Request $request)
    {
        dd($request->all());
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);



        $admin = Admin::where('email', $request->email)->first();
        dd($admin);

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            return redirect()->route('admin.dashboard');
        }

        // if ($admin && md5($request->password) === $admin->password) {
        //     session(['admin_id' => $admin->id, 'admin_name' => $admin->username]);

        //     return redirect()->route('admin.dashboard');
        // }

        return redirect()->back()->with('error', 'Invalid email or password');
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_name']);

        return redirect()->route('admin.login');
    }
}
