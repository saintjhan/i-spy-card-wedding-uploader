<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('photo_ai_analyses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('photo_id')
                ->unique()
                ->constrained('photos')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('quality_score')->nullable();

            $table->boolean('is_blurry')->nullable();
            $table->boolean('is_too_dark')->nullable();
            $table->boolean('is_overexposed')->nullable();
            $table->boolean('is_screenshot')->nullable();
            $table->boolean('is_wedding_relevant')->nullable();

            $table->string('safety_status')->nullable();

            $table->decimal('confidence', 5, 4)->nullable();

            $table->text('reason')->nullable();

            $table->string('status')->default('pending');

            $table->timestamp('processed_at')->nullable();

            $table->text('error')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('safety_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photo_ai_analyses');
    }
};