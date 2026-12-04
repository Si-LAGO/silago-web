<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthService
{
    /**
     * Validasi email adalah @mhs.polines.ac.id.
     */
    protected function validatePolinesEmail(string $email): void
    {
        $emailDomain = strtolower(substr(strrchr($email, '@'), 1));
        if ($emailDomain !== 'mhs.polines.ac.id') {
            throw new \RuntimeException('Email harus menggunakan email mahasiswa @mhs.polines.ac.id.');
        }
    }

    /**
     * Validasi audience token agar token dari aplikasi pihak ketiga tidak dapat dipakai ulang.
     */
    protected function verifyTokenAudience(string $accessToken): void
    {
        $expectedClientId = config('services.google.client_id');
        if (empty($expectedClientId)) {
            return;
        }

        $response = Http::timeout(5)->get('https://oauth2.googleapis.com/tokeninfo', [
            'access_token' => $accessToken,
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Token Google tidak valid atau telah kedaluwarsa.');
        }

        $aud = (string) ($response->json('aud') ?? $response->json('azp') ?? '');
        if ($aud === '' || ! hash_equals((string) $expectedClientId, $aud)) {
            throw new \RuntimeException('Token Google tidak diterbitkan untuk aplikasi ini.');
        }
    }

    /**
     * Handle callback dari Google OAuth.
     */
    public function handleCallback(string $accessToken): array
    {
        try {
            $this->verifyTokenAudience($accessToken);

            $provider = Socialite::driver('google')->stateless();
            $googleUser = $provider->userFromToken($accessToken);

            $email = (string) $googleUser->getEmail();
            $name = (string) $googleUser->getName();
            $googleId = (string) $googleUser->getId();
            $avatar = $googleUser->getAvatar();

            $rawUser = is_array($googleUser->user ?? null) ? $googleUser->user : [];
            $isEmailVerified = $rawUser['verified_email'] ?? $rawUser['email_verified'] ?? true;
            if (! $isEmailVerified) {
                throw new \RuntimeException('Email Google Anda belum terverifikasi.');
            }

            // Validasi domain
            $this->validatePolinesEmail($email);

            $user = User::where('google_id', $googleId)
                ->orWhere('email', $email)
                ->first();

            if ($user) {
                // Update data Google jika belum ada
                $updates = [];
                if (! $user->google_id) {
                    $updates['google_id'] = $googleId;
                }
                if (! $user->avatar && $avatar) {
                    $updates['avatar'] = $avatar;
                }
                if (! $user->email_verified_at) {
                    $updates['email_verified_at'] = now();
                }
                if ($user->email_domain_verified === null) {
                    $updates['email_domain_verified'] = true;
                }
                if ($updates !== []) {
                    $user->update($updates);
                }
            } else {
                // Buat user baru
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'google_id' => $googleId,
                    'avatar' => $avatar,
                    'role' => 'user',
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'email_domain_verified' => true,
                    'password' => bcrypt(str()->random(32)),
                ]);
            }

            // Cek akun ditangguhkan
            if ($user->status === 'suspended') {
                throw new \RuntimeException('Akun Anda telah ditangguhkan.');
            }

            return [
                'user' => $user,
                'token' => $user->createToken('silago_api')->plainTextToken,
            ];
        } catch (\RuntimeException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Google Auth Error: '.$e->getMessage());
            throw $e;
        }
    }
}
