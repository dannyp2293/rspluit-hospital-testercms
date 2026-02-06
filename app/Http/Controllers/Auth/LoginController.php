<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
    protected $redirectTo = '/home';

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

    public function login(Request $request)
    {
        // Tentukan field login: email atau username
        $loginInput = $request->input('login');
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Gabungkan input agar dikenali oleh Auth
        $request->merge([$fieldType => $loginInput]);

        // Validasi login + reCAPTCHA
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'g-recaptcha-response' => 'required|captcha',
        ]);

        // Ambil user berdasarkan email atau username
        $user = User::where($fieldType, $loginInput)->first();

        // Jika user tidak ditemukan
        if (!$user) {
            return back()->withErrors([
                'login' => 'Akun tidak ditemukan.',
            ])->withInput();
        }

        // Jika user tidak aktif
        if (!$user->is_active) {
            return back()->withErrors([
                'login' => 'Akun Anda tidak aktif.',
            ])->withInput();
        }

        // Jika user aktif, coba login
        if (Auth::attempt([
            $fieldType => $loginInput,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();
            return $this->sendLoginResponse($request);
        }

        // Jika login gagal karena password salah
        return back()->withErrors([
            'login' => 'Password salah.',
        ])->withInput();
    }
}
