<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name')->default('Anonymous');
            // Path (relative to the "public" disk) of the file shown in the
            // gallery. Null for videos until the compression job finishes.
            $table->string('disk_path')->nullable();
            // Where the untouched upload lives while a video is being
            // compressed (mirrors the original project's original_videos/).
            $table->string('original_video_path')->nullable();
            $table->string('extension', 10);
            $table->enum('type', ['image', 'video']);
            $table->string('icon');
            $table->boolean('converted')->default(true);
            $table->timestamps();

            $table->index(['converted', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
