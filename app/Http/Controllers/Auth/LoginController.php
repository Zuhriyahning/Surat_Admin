<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth; // Penting: Import Auth Facade
use App\Providers\RouteServiceProvider; // Penting: Import RouteServiceProvider

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/home'; // Komentari atau hapus baris ini

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Get the URL to redirect to after login.
     *
     * @return string
     */
    protected function redirectTo()
    {
        // Cek jika user yang login memiliki role 'admin'
        if (Auth::user()->role === 'admin') {
            // Jika admin, arahkan ke rute dashboard admin
            return route('admin.dashboard');
        }
        // Jika bukan admin (user biasa), tetap arahkan ke HOME default
        return RouteServiceProvider::HOME;
    }
}