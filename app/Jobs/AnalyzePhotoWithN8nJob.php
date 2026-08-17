<?php

namespace App\Jobs;

use App\Models\Photo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Throwable;

class AnalyzePhotoWithN8nJob implements ShouldQueue
{
    use Queueable;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying.
     */
    public array $backoff = [10, 30, 60];

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $photoId
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (! config('ai.enabled')) {
            return;
        }

        $photo = Photo::find($this->photoId);

        if (! $photo) {
            return;
        }

        $analysis = $photo->aiAnalysis()->firstOrCreate(
            [],
            [
                'status' => 'pending',
            ]
        );

        $analysis->update([
            'status' => 'processing',
            'error' => null,
        ]);

        $webhookUrl = config('ai.n8n_webhook_url');
        $secret = config('ai.n8n_secret');

        if (! $webhookUrl || ! $secret) {
            $analysis->update([
                'status' => 'failed',
                'error' => 'n8n AI configuration is incomplete.',
            ]);

            return;
        }

        $response = Http::timeout(30)
            ->withHeaders([
                'X-AI-Webhook-Secret' => $secret,
                'Accept' => 'application/json',
            ])
            ->post($webhookUrl, [
                'photo_id' => $photo->id,
                'wedding_slug' => $photo->wedding_slug,
                'challenge_key' => $photo->challenge_key,
                'media_type' => $photo->type,
                'media_url' => $this->mediaUrl($photo),
            ]);

        if ($response->failed()) {
            throw new \RuntimeException(
                'n8n webhook request failed with HTTP '.$response->status().'.'
            );
        }
    }

    /**
     * Build the URL n8n will use to retrieve the media.
     */
    protected function mediaUrl(Photo $photo): string
    {
        return asset('storage/'.$photo->disk_path);
    }

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        $photo = Photo::find($this->photoId);

        if (! $photo) {
            return;
        }

        $analysis = $photo->aiAnalysis()->firstOrCreate([]);

        $analysis->update([
            'status' => 'failed',
            'error' => $exception->getMessage(),
        ]);
    }
}