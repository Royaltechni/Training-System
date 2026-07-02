<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // if (Auth::attempt($credentials, $request->boolean('remember'))) {
        //     $request->session()->regenerate();
        //     return $this->redirectUser(Auth::user());
        // }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $user = Auth::user();

            // السماح للـ Super Admin فقط
            if ($user->role !== 'super_admin') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'ليس لديك صلاحية لتسجيل الدخول.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    protected function redirectUser($user)
    {
        switch ($user->role) {
            case 'super_admin':
                return redirect()->intended('/admin/dashboard');
            case 'trainer':
                return redirect()->intended('/trainer/dashboard');
            case 'school_admin':
                return redirect()->intended('/school/dashboard');
            case 'teacher':
                return redirect()->intended('/teacher/dashboard');
            default:
                Auth::logout();
                return redirect()->route('login')->withErrors(['email' => 'دور المستخدم غير معروف.']);
        }
    }
}
