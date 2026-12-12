@extends('admin.layout.app')
@section('title', 'Pengaturan')

@section('content')
@php
    $me = auth()->user();
    $bannedWordsEnabled = ($settings['banned_words_enabled'] ?? '0') === '1';
    $bannedWordsValue = $settings['banned_words'] ?? '';
@endphp

<div class="mx-auto max-w-4xl space-y-5 sm:space-y-6">

    <div>
        <h1 class="text-xl font-extrabold tracking-[-0.4px] text-ink sm:text-[22px]">Pengaturan</h1>
        <p class="mt-0.5 text-[13px] text-muted">Kelola akun admin, aturan moderasi konten, dan keamanan sesi</p>
    </div>

    {{-- Pengaturan Akun (Admin) --}}
    <form method="POST" action="{{ route('admin.settings.account') }}" enctype="multipart/form-data"
          x-data="{ photoPreview: null, fileName: '' }"
          class="overflow-hidden rounded-xl border border-line bg-white shadow-card">
        @csrf

        <div class="p-4 sm:p-6">
            <h2 class="border-b border-line pb-3 text-[15px] font-bold text-ink sm:text-base">Pengaturan Akun (Admin)</h2>

            <div class="mt-4 space-y-5">
                {{-- Foto Profil — responsif tanpa overflow di mobile --}}
                <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                    <img :src="photoPreview || '{{ $me->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($me->name ?? 'Admin') }}'"
                         alt="Foto Profil"
                         class="h-16 w-16 shrink-0 rounded-full border-2 border-line object-cover sm:h-20 sm:w-20">

                    <div class="w-full min-w-0 flex-1">
                        <p class="text-sm font-semibold text-ink">Foto Profil</p>

                        <div class="mt-2 flex flex-wrap items-center gap-2.5">
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-brand px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-800">
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span>Pilih Foto</span>
                                <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" class="sr-only"
                                       @change="const f = $event.target.files[0]; if (f) { fileName = f.name; photoPreview = URL.createObjectURL(f); }">
                            </label>
                            <span class="min-w-0 max-w-full truncate text-xs text-muted" x-text="fileName || 'Belum ada file dipilih'"></span>
                        </div>

                        <p class="mt-1.5 text-xs leading-relaxed text-faint">
                            Format JPG, PNG, atau WebP (maks. 5 MB). Pratinjau muncul sebelum disimpan.
                        </p>

                        @if($me->profile_photo)
                            <label class="mt-2.5 inline-flex cursor-pointer items-center gap-2 text-xs text-muted">
                                <input type="checkbox" name="remove_photo" value="1"
                                       @change="if ($event.target.checked) { fileName = ''; photoPreview = 'https://ui-avatars.com/api/?name=' + encodeURIComponent('{{ $me->name ?? 'Admin' }}'); }"
                                       class="h-4 w-4 rounded border-line text-brand focus:ring-brand">
                                <span>Hapus foto saat ini</span>
                            </label>
                        @endif

                        @error('profile_photo')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label for="admin_name" class="mb-1.5 block text-xs font-semibold text-ink">Nama Lengkap</label>
                        <input id="admin_name" type="text" name="name" value="{{ old('name', $me->name) }}" required
                               class="w-full rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        <p class="mt-1 text-[11px] text-faint">Nama tampilan yang muncul di panel admin &amp; log.</p>
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="min-w-0">
                        <label for="admin_email" class="mb-1.5 block text-xs font-semibold text-ink">Email</label>
                        <input id="admin_email" type="email" name="email" value="{{ old('email', $me->email) }}" required
                               class="w-full rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="min-w-0 sm:col-span-2 sm:max-w-sm">
                        <label for="admin_phone" class="mb-1.5 block text-xs font-semibold text-ink">No. HP / WhatsApp</label>
                        <input id="admin_phone" type="text" name="phone" value="{{ old('phone', $me->phone) }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label for="admin_password" class="mb-1.5 block text-xs font-semibold text-ink">Password Baru</label>
                        <input id="admin_password" type="password" name="password" autocomplete="new-password"
                               placeholder="Kosongkan jika tidak diubah"
                               class="w-full rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="min-w-0">
                        <label for="admin_password_confirmation" class="mb-1.5 block text-xs font-semibold text-ink">Konfirmasi Password</label>
                        <input id="admin_password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="w-full rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end border-t border-line bg-slate-50/70 px-4 py-3.5 sm:px-6">
            <button type="submit"
                    class="w-full rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 sm:w-auto sm:py-2">
                Simpan Akun
            </button>
        </div>
    </form>

    {{-- Moderasi Konten — alur kerja jelas + live preview kata terlarang --}}
    <form method="POST" action="{{ route('admin.settings.update') }}"
          x-data="{
              enabled: {{ $bannedWordsEnabled ? 'true' : 'false' }},
              rawWords: @js($bannedWordsValue),
              get wordsList() {
                  return this.rawWords
                      .split(/[\n,]+/)
                      .map(w => w.trim())
                      .filter(Boolean);
              }
          }"
          class="overflow-hidden rounded-xl border border-line bg-white shadow-card">
        @csrf
        @method('PUT')
        <input type="hidden" name="form_section" value="moderation">

        <div class="p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                <div>
                    <h2 class="text-[15px] font-bold text-ink sm:text-base">Moderasi Konten Otomatis</h2>
                    <p class="mt-0.5 text-xs text-muted">Deteksi otomatis kata terlarang pada nama dan deskripsi barang</p>
                </div>
                <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold"
                      :class="enabled ? 'border-brand-200 bg-brand-50 text-brand-700' : 'border-slate-200 bg-slate-100 text-muted'"
                      x-text="enabled ? 'Aktif' : 'Nonaktif'"></span>
            </div>

            {{-- Penjelasan konsep 3 langkah --}}
            <div class="mt-4 rounded-lg border border-line bg-page p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Cara Kerja Filter</p>
                <div class="mt-2.5 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                    <div class="flex items-start gap-2">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-50 text-[11px] font-bold text-brand-700">1</span>
                        <p class="text-xs leading-relaxed text-muted"><strong class="text-ink">Unggah Barang:</strong> Pengguna mengunggah atau mengubah barang di aplikasi.</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-50 text-[11px] font-bold text-brand-700">2</span>
                        <p class="text-xs leading-relaxed text-muted"><strong class="text-ink">Auto-Flag:</strong> Jika ada kata cocok, barang ditandai <em>flagged</em> (tidak langsung terhapus).</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-50 text-[11px] font-bold text-brand-700">3</span>
                        <p class="text-xs leading-relaxed text-muted"><strong class="text-ink">Keputusan Admin:</strong> Tanda muncul di <a href="{{ route('admin.verification.index') }}" class="font-semibold text-brand-700 underline">Verifikasi Barang</a> untuk disetujui/ditolak.</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 space-y-4">
                {{-- Toggle switch --}}
                <label for="banned_words_enabled" class="flex cursor-pointer items-center justify-between gap-4 rounded-lg border border-line p-3.5 transition hover:bg-slate-50/70">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-ink">Aktifkan Pemindaian Kata Terlarang</p>
                        <p class="mt-0.5 text-xs text-muted">Tandai barang secara otomatis bila mengandung kata pada daftar di bawah</p>
                    </div>
                    <div class="relative shrink-0">
                        <input type="checkbox" name="banned_words_enabled" value="1" id="banned_words_enabled"
                               x-model="enabled" class="peer sr-only">
                        <div class="h-6 w-11 rounded-full bg-slate-200 transition peer-checked:bg-brand"></div>
                        <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition peer-checked:translate-x-5"></div>
                    </div>
                </label>

                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="banned_words" class="text-xs font-semibold text-ink">Daftar Kata Terlarang</label>
                        <span class="text-[11px] font-medium text-faint" x-text="wordsList.length + ' kata dipantau'"></span>
                    </div>
                    <textarea id="banned_words" name="banned_words" rows="3" x-model="rawWords"
                              placeholder="Contoh: judi, narkoba, senjata, penipuan"
                              class="w-full rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"></textarea>
                    <p class="mt-1 text-[11px] text-faint">Pisahkan setiap kata dengan koma (<code>,</code>) atau baris baru. Pencocokan tidak peka huruf besar/kecil.</p>

                    {{-- Live tag preview --}}
                    <div x-show="wordsList.length > 0" class="mt-3 flex flex-wrap gap-1.5">
                        <template x-for="(word, idx) in wordsList.slice(0, 30)" :key="idx">
                            <span class="inline-flex items-center rounded-md border border-line bg-page px-2 py-0.5 text-[11px] font-medium text-ink" x-text="word"></span>
                        </template>
                        <span x-show="wordsList.length > 30" class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium text-faint"
                              x-text="'+' + (wordsList.length - 30) + ' lainnya'"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end border-t border-line bg-slate-50/70 px-4 py-3.5 sm:px-6">
            <button type="submit"
                    class="w-full rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 sm:w-auto sm:py-2">
                Simpan Moderasi
            </button>
        </div>
    </form>

    {{-- Keamanan (Session Timeout) --}}
    <form method="POST" action="{{ route('admin.settings.update') }}"
          class="overflow-hidden rounded-xl border border-line bg-white shadow-card">
        @csrf
        @method('PUT')
        <input type="hidden" name="form_section" value="security">

        <div class="p-4 sm:p-6">
            <h2 class="border-b border-line pb-3 text-[15px] font-bold text-ink sm:text-base">Keamanan Sesi</h2>

            <div class="mt-4 max-w-sm">
                <label for="session_timeout_minutes" class="mb-1.5 block text-xs font-semibold text-ink">Waktu Sesi (Menit)</label>
                <input id="session_timeout_minutes" type="number" name="session_timeout_minutes"
                       value="{{ $settings['session_timeout_minutes'] ?? 120 }}" min="5" max="1440"
                       class="w-full rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                <p class="mt-1.5 text-[11px] text-faint">Sesi admin otomatis berakhir jika tidak ada aktivitas selama durasi ini.</p>
            </div>
        </div>

        <div class="flex justify-end border-t border-line bg-slate-50/70 px-4 py-3.5 sm:px-6">
            <button type="submit"
                    class="w-full rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 sm:w-auto sm:py-2">
                Simpan Keamanan
            </button>
        </div>
    </form>
</div>
@endsection
