<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ConfigController extends Controller
{
    public function index()
    {
        $payload = Cache::remember('api:app_config', 600, function () {
            $settings = DB::table('settings')->pluck('value', 'key');

            $bannedWordsRaw = $settings['banned_words'] ?? '';
            $bannedWords = $bannedWordsRaw
                ? array_values(array_filter(array_map('trim', explode(',', strtolower($bannedWordsRaw)))))
                : [];

            return [
                'max_photos' => 3,
                'listing_active_days' => isset($settings['listing_active_days']) ? (int) $settings['listing_active_days'] : 30,
                'banned_words_enabled' => isset($settings['banned_words_enabled']) ? filter_var($settings['banned_words_enabled'], FILTER_VALIDATE_BOOLEAN) : true,
                'banned_words' => $bannedWords,
                'report_reasons' => [
                    'Penipuan',
                    'Barang terlarang',
                    'Sengketa transaksi',
                    'Perilaku pengguna',
                    'Foto tidak sesuai',
                    'Spam chat',
                    'Lainnya',
                ],
                'allowed_email_domains' => $settings['allowed_email_domains'] ?? '',
            ];
        });

        return response()->json($payload);
    }
}
