<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_settings', function (Blueprint $table) {
            $table->id();

            $table->string('wedding_slug')->unique()->default('default');
            $table->string('theme_name')->nullable();

            $table->string('theme_primary', 7)->default('#6f7b48');
            $table->string('theme_accent', 7)->default('#87b9e9');
            $table->string('theme_background', 7)->default('#faf8f5');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_settings');
    }
};