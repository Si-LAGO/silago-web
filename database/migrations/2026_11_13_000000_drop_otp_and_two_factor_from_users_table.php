<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fitur OTP (login 2FA & reset password) dihapus. Autentikasi hanya
 * email/password atau Google OAuth, sehingga kolom OTP dan flag 2FA
 * tidak lagi dipakai.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'otp_code',
                'otp_expires_at',
                'two_factor_enabled',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('otp_code')->nullable()->after('avatar');
            $table->timestamp('otp_expires_at')->nullable()->after('otp_code');
            $table->boolean('two_factor_enabled')->default(true)->after('email_domain_verified');
        });
    }
};
