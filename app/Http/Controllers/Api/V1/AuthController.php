<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\GoogleAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    protected GoogleAuthService $googleAuthService;

    public function __construct(GoogleAuthService $googleAuthService)
    {
        $this->googleAuthService = $googleAuthService;
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'status' => 'active',
        ]);

        // Set email_domain_verified untuk email @mhs.polines.ac.id
        $emailDomain = strtolower(substr(strrchr($request->email, '@'), 1));
        if ($emailDomain === 'mhs.polines.ac.id') {
            $user->update(['email_domain_verified' => true]);
        }

        $code = rand(100000, 999999);
        Cache::put('email_verify_'.$user->email, $code, now()->addMinutes(15));

        return response()->json([
            'message' => 'Registrasi berhasil. Silakan cek email untuk kode verifikasi.',
            'user' => new UserResource($user),
        ], 201);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required',
        ]);

        $cachedCode = Cache::get('email_verify_'.$request->email);

        if (! $cachedCode || $cachedCode != $request->code) {
            return response()->json(['message' => 'Kode verifikasi tidak valid atau kedaluwarsa.', 'errors' => ['code' => ['Kode tidak valid']]], 400);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update(['email_verified_at' => now()]);
        Cache::forget('email_verify_'.$request->email);

        return response()->json([
            'message' => 'Email berhasil diverifikasi',
            'user' => new UserResource($user),
        ]);
    }

    public function resendVerification(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $key = 'resend_verification_'.$request->email;
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return response()->json(['message' => 'Terlalu banyak percobaan. Tunggu beberapa saat.'], 429);
        }
        RateLimiter::hit($key, 60);

        $user = User::where('email', $request->email)->firstOrFail();
        if ($user->email_verified_at) {
            return response()->json(['message' => 'Email sudah diverifikasi.'], 400);
        }

        $code = rand(100000, 999999);
        Cache::put('email_verify_'.$user->email, $code, now()->addMinutes(15));

        return response()->json(['message' => 'Kode verifikasi telah dikirim ulang.']);
    }

    public function login(LoginRequest $request)
    {
        $key = 'login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['message' => 'Terlalu banyak percobaan login. Silakan coba lagi nanti.', 'errors' => []], 429);
        }

        $loginInput = $request->login;
        $attempt = false;

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $attempt = Auth::attempt(['email' => $loginInput, 'password' => $request->password]);
        } else {
            $attempt = Auth::attempt(['nim' => $loginInput, 'password' => $request->password]);
        }

        if (! $attempt) {
            RateLimiter::hit($key);

            return response()->json([
                'message' => 'Email/NIM atau kata sandi tidak cocok.',
                'errors' => ['login' => ['Email/NIM atau kata sandi salah.']],
            ], 401);
        }

        $user = Auth::user();
        if ($user->status === 'suspended') {
            Auth::logout();

            return response()->json(['message' => 'Akun ditangguhkan.', 'errors' => []], 401);
        }

        RateLimiter::clear($key);

        $token = $user->createToken('silago_api')->plainTextToken;

        if ($request->filled('fcm_token')) {
            $user->update(['fcm_token' => $request->fcm_token]);
        }

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Login dengan Google OAuth.
     */
    public function loginGoogle(Request $request)
    {
        $request->validate([
            'access_token' => 'required|string',
        ]);

        try {
            $result = $this->googleAuthService->handleCallback($request->access_token);
            $user = $result['user'];

            if ($user->status === 'suspended') {
                throw new \Exception('Akun Anda telah ditangguhkan.');
            }

            if ($request->filled('fcm_token')) {
                $user->update(['fcm_token' => $request->fcm_token]);
            }

            return response()->json([
                'token' => $result['token'],
                'user' => new UserResource($user),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['google' => [$e->getMessage()]],
            ], 400);
        }
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        // Lepas token FCM agar perangkat tidak lagi menerima push akun ini.
        $user->update(['fcm_token' => null]);
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }
}
