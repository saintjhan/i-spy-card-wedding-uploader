<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePhotoUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $allowed = array_merge(
            config('wedding.allowed_image_extensions'),
            config('wedding.allowed_video_extensions'),
        );

        $maxUploadKb = (int) config('wedding.max_upload_kb');

        return [
            'name' => ['nullable', 'string', 'max:100'],
            'guest_token' => ['required', 'string', 'size:64'],
            'challenge_key' => ['required', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:500'],
            // bootstrap-fileinput uploads each selected file in its own
            // request, so 'files' is a single UploadedFile, not an array —
            // matching the original upload.php behaviour.
            'files' => [
                'required',
                'file',
                'max:'.$maxUploadKb,
                'extensions:'.implode(',', $allowed),
                'mimes:'.implode(',', $allowed),
            ],
        ];
    }

    /**
     * The guest name, sanitised the same way the original PHP script did:
     * strip anything that isn't a letter/number/space, then title-case it.
     */
    public function cleanedGuestName(): string
    {
        $name = trim((string) $this->input('name', ''));
        $name = preg_replace('/[^A-Za-z0-9 ]/', '', $name) ?? '';
        $name = trim($name);

        return $name === '' ? 'Anonymous' : ucwords(strtolower($name));
    }
}