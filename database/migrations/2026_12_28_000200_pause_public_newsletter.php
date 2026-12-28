<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('homepage_settings')
            ->where('setting_key', 'newsletter_enabled')
            ->update([
                'value' => json_encode(false),
                'updated_at' => now(),
            ]);

        Cache::forget('homepage_settings.grouped');
    }

    public function down(): void
    {
        DB::table('homepage_settings')
            ->where('setting_key', 'newsletter_enabled')
            ->update([
                'value' => json_encode(true),
                'updated_at' => now(),
            ]);

        Cache::forget('homepage_settings.grouped');
    }
};
