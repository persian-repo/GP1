<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(private OtpService $otp) {}

    /* ─── فرم ورود ─── */
    public function showLogin()
    {
        if (auth()->check()) {
            return redirect()->route('account.dashboard');
        }
        return view('front.auth.login');
    }

    /* ─── ارسال کد ─── */
    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
        ], [
            'phone.required' => 'شماره تلفن را وارد کنید.',
        ]);

        $phone = $this->otp->normalizePhone($data['phone']);
        if (!$phone) {
            return back()->withInput()->withErrors(['phone' => 'شماره تلفن معتبر نیست.']);
        }

        $result = $this->otp->send($phone, $request->ip());

        if (!$result['ok']) {
            return back()->withInput()->withErrors(['phone' => $result['message']]);
        }

        session(['otp_phone' => $phone]);

        return redirect()->route('login.verify');
    }

    /* ─── فرم تأیید کد ─── */
    public function showVerify()
    {
        $phone = session('otp_phone');
        if (!$phone) {
            return redirect()->route('login');
        }
        return view('front.auth.verify', ['phone' => $phone]);
    }

    /* ─── تأیید کد و ورود ─── */
    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'min:4', 'max:6'],
        ], [
            'code.required' => 'کد تأیید را وارد کنید.',
        ]);

        $phone = session('otp_phone');
        if (!$phone) {
            return redirect()->route('login')->withErrors(['phone' => 'نشست منقضی شده است.']);
        }

        $result = $this->otp->verify($phone, $data['code']);

        if (!$result['ok']) {
            return back()->withErrors(['code' => $result['message']]);
        }

        // ساخت یا یافتن کاربر
        $user = User::firstOrCreate(
            ['phone' => $phone],
            [
                'password' => Hash::make(Str::random(32)),
                'name'     => null,
            ]
        );

        Auth::login($user, true);
        $request->session()->forget('otp_phone');
        $request->session()->regenerate();

        return redirect()->intended(route('account.dashboard'))
            ->with('success', 'خوش آمدید!');
    }

    /* ─── ارسال دوباره ─── */
    public function resend(Request $request)
    {
        $phone = session('otp_phone');
        if (!$phone) {
            return redirect()->route('login');
        }

        $result = $this->otp->send($phone, $request->ip());

        if (!$result['ok']) {
            return back()->withErrors(['code' => $result['message']]);
        }

        return back()->with('success', 'کد جدید ارسال شد.');
    }

    /* ─── خروج ─── */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'با موفقیت خارج شدید.');
    }
}