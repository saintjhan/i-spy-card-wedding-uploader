<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photo_ai_analyses', function (Blueprint $table) {
            $table->boolean('challenge_met')
                ->nullable()
                ->after('is_wedding_relevant');

            $table->text('challenge_reason')
                ->nullable()
                ->after('reason');
        });
    }

    public function down(): void
    {
        Schema::table('photo_ai_analyses', function (Blueprint $table) {
            $table->dropColumn([
                'challenge_met',
                'challenge_reason',
            ]);
        });
    }
};