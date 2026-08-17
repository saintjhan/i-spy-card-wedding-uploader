<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->string('guest_token', 64)->nullable()->after('guest_name')->index();
            $table->string('challenge_key', 80)->nullable()->after('guest_token')->index();
            $table->string('caption', 500)->nullable()->after('challenge_key');
        });
    }

    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->dropIndex(['guest_token']);
            $table->dropIndex(['challenge_key']);
            $table->dropColumn(['guest_token', 'challenge_key', 'caption']);
        });
    }
};
