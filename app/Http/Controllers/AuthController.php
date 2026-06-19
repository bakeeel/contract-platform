<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('contracts.index'); // التوجيه للوحة التحكم الجديدة بـ Livewire
        }
        return view('auth.login');
    }

    /**
     * معالجة بيانات الدخول
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required'],
        ], [
            'name.required' => 'حقل الاسم مطلوب.',
            'password.required' => 'حقل كلمة المرور مطلوب.',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('contracts.index')); // التوجيه للوحة التحكم الجديدة بـ Livewire
        }

        return back()->withErrors([
            'name' => 'الاسم أو كلمة المرور غير صحيحة.',
        ])->onlyInput('name');
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('contracts.index'); // التوجيه لصفحة إنشاء عقد جديدة بعد تسجيل الخروج
    }
}