<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
        private readonly SettingService $settingService
    ) {}

    public function index(): View
    {
        $settings = $this->settingService->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'app_name' => ['nullable', 'string', 'max:255'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'listing_active_days' => ['nullable', 'integer', 'min:1'],
            'session_timeout_minutes' => ['nullable', 'integer', 'min:1'],
            'banned_words_enabled' => ['nullable', 'boolean'],
            'banned_words' => ['nullable', 'string'],
        ]);

        try {
            DB::transaction(function () use ($request) {
                if ($request->has('form_section')) {
                    $section = $request->input('form_section');
                    if ($section === 'general') {
                        foreach (['app_name', 'support_email', 'listing_active_days'] as $k) {
                            if ($request->has($k)) {
                                $this->settingService->set($k, $request->input($k));
                            }
                        }
                    } elseif ($section === 'moderation') {
                        $this->settingService->set('banned_words_enabled', $request->has('banned_words_enabled') ? '1' : '0');
                        if ($request->has('banned_words')) {
                            $this->settingService->set('banned_words', $request->input('banned_words'));
                        }
                    } elseif ($section === 'security') {
                        if ($request->has('session_timeout_minutes')) {
                            $this->settingService->set('session_timeout_minutes', $request->input('session_timeout_minutes'));
                        }
                    }
                } else {
                    $keys = [
                        'app_name', 'support_email', 'listing_active_days',
                        'session_timeout_minutes', 'banned_words'
                    ];

                    foreach ($keys as $key) {
                        if ($request->has($key)) {
                            $this->settingService->set($key, $request->input($key));
                        }
                    }

                    if ($request->has('has_checkboxes')) {
                        foreach (['banned_words_enabled'] as $checkbox) {
                            $this->settingService->set($checkbox, $request->has($checkbox) ? '1' : '0');
                        }
                    }
                }

                if (method_exists($this->settingService, 'clearCache')) {
                    $this->settingService->clearCache();
                }

                $this->auditLogService->logSetting('Ubah pengaturan', 'Pengaturan sistem');
            });

            return back()->with('success', 'Pengaturan berhasil disimpan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan pengaturan: ' . $e->getMessage());
        }
    }

    /**
     * Perbarui akun admin yang sedang login (nama, email, no. HP,
     * foto profil, dan password opsional).
     */
    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'        => ['nullable', 'string', 'max:30'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'password'     => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            DB::transaction(function () use ($request, $user, $validated) {
                if ($request->hasFile('profile_photo')) {
                    if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                        Storage::disk('public')->delete($user->profile_photo);
                    }
                    $file = $request->file('profile_photo');
                    $ext = strtolower($file->extension() ?: 'webp');
                    if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        $ext = 'webp';
                    }
                    $user->profile_photo = $file->storeAs(
                        'profile-photos',
                        Str::uuid() . '.' . $ext,
                        'public'
                    );
                }

                if ($request->boolean('remove_photo')) {
                    if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                        Storage::disk('public')->delete($user->profile_photo);
                    }
                    $user->profile_photo = null;
                }

                $user->name = $validated['name'];
                $user->email = $validated['email'];
                $user->phone = $validated['phone'] ?? null;

                if (! empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                $user->save();

                $this->auditLogService->log(
                    'setting',
                    'Ubah Akun Admin',
                    "Pengguna #{$user->id} ({$user->name})",
                    'Perubahan data akun admin oleh dirinya sendiri'
                );
            });

            return back()->with('success', 'Akun berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui akun: ' . $e->getMessage());
        }
    }
}
