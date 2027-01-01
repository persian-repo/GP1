<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(private OtpService $otp) {}

    public function sendOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
        ], ['phone.required' => 'شماره تلفن را وارد کنید.']);

        $phone = $this->otp->normalizePhone($data['phone']);
        if (!$phone) {
            return response()->json(['success' => false, 'message' => 'شماره تلفن معتبر نیست.'], 422);
        }

        $result = $this->otp->send($phone, $request->ip());
        if (!$result['ok']) {
            return response()->json(['success' => false, 'message' => $result['message'] ?? 'خطا در ارسال کد.'], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'کد تأیید ارسال شد.',
            'phone'   => $phone,
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'code'  => ['required', 'string', 'min:4', 'max:6'],
        ], [
            'code.required' => 'کد تأیید را وارد کنید.',
        ]);

        $phone = $this->otp->normalizePhone($data['phone']);
        if (!$phone) {
            return response()->json(['success' => false, 'message' => 'شماره تلفن معتبر نیست.'], 422);
        }

        $result = $this->otp->verify($phone, $data['code']);
        if (!$result['ok']) {
            return response()->json(['success' => false, 'message' => $result['message'] ?? 'کد نامعتبر است.'], 422);
        }

        $user = User::firstOrCreate(
            ['phone' => $phone],
            [
                'password' => Hash::make(Str::random(32)),
                'name'     => null,
            ]
        );

        $token = $user->createToken('android')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'خوش آمدید!',
            'token'   => $token,
            'user'    => new UserResource($user),
        ]);
    }

    public function resendOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $phone = $this->otp->normalizePhone($data['phone']);
        if (!$phone) {
            return response()->json(['success' => false, 'message' => 'شماره تلفن معتبر نیست.'], 422);
        }

        $result = $this->otp->send($phone, $request->ip());
        if (!$result['ok']) {
            return response()->json(['success' => false, 'message' => $result['message'] ?? 'خطا در ارسال کد.'], 422);
        }

        return response()->json(['success' => true, 'message' => 'کد جدید ارسال شد.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'user'    => new UserResource($request->user()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['success' => true, 'message' => 'با موفقیت خارج شدید.']);
    }
}