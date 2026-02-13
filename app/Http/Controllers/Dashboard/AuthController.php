<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('dashboard.auth-login');
    }

    public function login(LoginRequest $request)
    {
        if (auth('web')->attempt($request->validated())) {
            session()->regenerate();
            //            dd("dd");
            return redirect()->route('admin.home');
        }
        return back()->with(['error' => __('dashboard.email or password or both are wrong')]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }


}
