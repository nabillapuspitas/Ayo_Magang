<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| SALURAN NOTIFIKASI
|--------------------------------------------------------------------------
|
| channel : website / email / whatsapp
| sent_at : waktu notifikasi dikirim
|
*/

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {

            if (!Schema::hasColumn('notifications', 'channel')) {
                $table->string('channel', 20)
                    ->default('website')
                    ->after('related_type');
            }

            if (!Schema::hasColumn('notifications', 'sent_at')) {
                $table->timestamp('sent_at')
                    ->nullable()
                    ->after('channel');
            }

        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn([
                'channel',
                'sent_at',
            ]);
        });
    }
};
