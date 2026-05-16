<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:3', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $this->recordLogin($request, $user);

        return redirect()->route('dashboard')->with('status', 'تم إنشاء الحساب وتسجيل الدخول بنجاح.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'username' => 'بيانات الدخول غير صحيحة.',
            ])->onlyInput('username');
        }

        $request->session()->regenerate();
        $this->recordLogin($request, $request->user());

        return redirect()->intended(route('dashboard'))->with('status', 'تم تسجيل الدخول بنجاح.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'تم تسجيل الخروج.');
    }

    private function recordLogin(Request $request, User $user): void
    {
        $log = LoginLog::create([
            'user_id' => $user->id,
            'username' => $user->username,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'logged_in_at' => now(),
        ]);

        AppNotification::create([
            'type' => 'login',
            'title' => 'تسجيل دخول جديد',
            'body' => "دخل المستخدم {$user->name} إلى المنظومة في {$log->logged_in_at->format('Y-m-d H:i')}.",
            'login_log_id' => $log->id,
        ]);
    }
}
