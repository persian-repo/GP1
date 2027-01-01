<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],
            'password' => [
                'required',
                'string',
            ],
        ], [
            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'password.required' => 'رمز عبور الزامی است.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => 'اطلاعات ورود صحیح نیست.',
            ]);
        }

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | Optional Admin Check
        |--------------------------------------------------------------------------
        | اگر فیلدی مثل is_admin در users داری، این بخش را فعال کن.
        */

        // if (! Auth::user()->is_admin) {
        //     Auth::logout();
        //
        //     $request->session()->invalidate();
        //     $request->session()->regenerateToken();
        //
        //     throw ValidationException::withMessages([
        //         'email' => 'شما اجازه ورود به پنل مدیریت را ندارید.',
        //     ]);
        // }

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('success', 'با موفقیت وارد شدید.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'با موفقیت خارج شدید.');
    }
}
