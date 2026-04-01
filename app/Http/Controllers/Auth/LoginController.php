<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Determine where to redirect users after login.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $role = Auth::user()->role_id;

        if ($role == 2) {
            return '/admin/dashboard';
        } elseif ($role == 1) {
            return '/user/dashboard';
        } elseif ($role == 3) {
            return '/developer/dashboard';
        }

        return '/';
    }


    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
