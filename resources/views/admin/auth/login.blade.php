<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود به پنل مدیریت</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
            font-family: Tahoma, Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: rtl;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
            padding: 32px;
        }

        .login-title {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: bold;
            color: #111827;
            text-align: center;
        }

        .login-subtitle {
            margin: 0 0 28px;
            font-size: 14px;
            color: #6b7280;
            text-align: center;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #374151;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 15px;
            outline: none;
            transition: all 0.2s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .error-text {
            margin-top: 6px;
            font-size: 13px;
            color: #dc2626;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            font-size: 14px;
            color: #374151;
        }

        .login-button {
            width: 100%;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            padding: 13px 16px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #1d4ed8;
        }

        .footer-text {
            margin-top: 22px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>

<div class="login-card">

    <h1 class="login-title">ورود به پنل مدیریت</h1>
    <p class="login-subtitle">برای ادامه، اطلاعات حساب مدیر را وارد کنید.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            اطلاعات وارد شده صحیح نیست.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div class="form-group">
            <label for="email">ایمیل</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                autofocus
            >

            @error('email')
                <div class="error-text">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">رمز عبور</label>

            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
            >

            @error('password')
                <div class="error-text">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <label class="remember-row">
            <input type="checkbox" name="remember" value="1">
            <span>مرا به خاطر بسپار</span>
        </label>

        <button type="submit" class="login-button">
            ورود
        </button>
    </form>

    <div class="footer-text">
        Admin Panel
    </div>

</div>

</body>
</html>
