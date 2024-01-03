<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class LoginService
{
    public function authenticated(): bool
    {
        if (Auth::check() && ! empty(Auth::user()->active)) {
            return true;
        } else {
            return false;
        }
    }
}
