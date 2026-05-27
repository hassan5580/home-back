<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends AdminController
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admins.auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        try {
            if (! Auth::attempt($credentials, $request->boolean('remember')?? true)) {
                return $this->errorBack('البريد الإلكتروني أو كلمة المرور غير صحيحة');
            }

            $request->session()->regenerate();

            return $this->successRedirect('تم تسجيل الدخول بنجاح', 'admin.dashboard');
        } catch (\Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->successRedirect('تم تسجيل الخروج بنجاح', 'login');
        } catch (\Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }
}


