<?php

namespace App\Services;

/**
 * ContentScanner: mencocokkan nama dan deskripsi barang dengan daftar
 * kata terlarang dari pengaturan sistem. Mengisi scan_result dan scan_note.
 *
 * Nilai scan_result: safe, flagged
 */
class ContentScanner
{
    public function __construct(
        private readonly SettingService $settings,
    ) {}

    /**
     * Pindai teks dan kembalikan [scan_result, scan_note].
     */
    public function scan(string $name, ?string $description = null): array
    {
        // Cek apakah filter aktif (menggunakan cache SettingService)
        $enabled = $this->settings->getBool('banned_words_enabled', false);
        if (! $enabled) {
            return ['safe', null];
        }

        $bannedWordsRaw = (string) ($this->settings->get('banned_words', '') ?? '');
        // Support separator koma atau newline
        $words = array_filter(
            array_map('trim', preg_split('/[\n,]/', strtolower($bannedWordsRaw)))
        );

        if (empty($words)) {
            return ['safe', null];
        }

        $text = strtolower($name . ' ' . ($description ?? ''));
        $found = [];

        foreach ($words as $word) {
            if ($word !== '' && str_contains($text, $word)) {
                $found[] = $word;
            }
        }

        if (empty($found)) {
            return ['safe', null];
        }

        return ['flagged', implode(', ', array_slice($found, 0, 5))];
    }
}
