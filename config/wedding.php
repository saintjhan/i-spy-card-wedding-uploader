<?php

return [

    // Page content — shown on the upload/gallery page.
    'title' => env('WEDDING_TITLE', 'Samuel and Emma<br>Wedding Photo Collection'),
    'image_banner' => env('WEDDING_BANNER', 'img/bg.png'),
    'lead' => env('WEDDING_LEAD', 'Hello everyone!'),
    'description' => env(
        'WEDDING_DESCRIPTION',
        "We're gathering all the wonderful memories captured at our wedding. If you have any photos, please share them with us here!"
    ),
    'description2' => env(
        'WEDDING_DESCRIPTION_2',
        'Please include your name so we can give credit. You can upload multiple pictures simultaneously using the file picker below. Videos may take a while to appear after uploading due to compression.'
    ),

    // File handling
    'max_upload_kb' => (int) env('WEDDING_MAX_UPLOAD_KB', 81920), // 80 MB
    'allowed_image_extensions' => [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp',
        'bmp',
        'heic',
        'heif',
    ],
    'allowed_video_extensions' => [
        'mov',
        'mp4',
        'avi',
        'wmv',
        'flv',
        'webm',
        'mkv',
    ],

    // Compress uploaded videos with ffmpeg via a queued job (mirrors the
    // original project's HandBrakeCLI + handbrake.sh pipeline).
    'compress_videos' => (bool) env('WEDDING_COMPRESS_VIDEOS', true),
    'ffmpeg_binary' => env('WEDDING_FFMPEG_BINARY', 'ffmpeg'),

    // Name → Font Awesome icon groups (case-insensitive match on guest name).
    // Anything not listed falls back to a generic user icon; "Anonymous" and
    // "Test" are handled automatically.
    'icon_groups' => [
        'ninja' => [
            'icon' => 'fa-solid fa-user-ninja fa-lg',
            'names' => explode(',', env('WEDDING_GROUP_NINJA', 'efti,eftihios,ft,cam,camilla,cameron,hexdro,peter')),
        ],
        'doctor' => [
            'icon' => 'fa-solid fa-user-doctor fa-lg',
            'names' => explode(',', env('WEDDING_GROUP_DOCTOR', 'art,artyom,artem,bella')),
        ],
        'injured' => [
            'icon' => 'fa-solid fa-user-injured fa-lg',
            'names' => explode(',', env('WEDDING_GROUP_INJURED', 'sofia,soffia,sofffia')),
        ],
        'photographers' => [
            'icon' => 'fa-solid fa-camera-retro fa-lg',
            'names' => explode(',', env('WEDDING_GROUP_PHOTOGRAPHERS', 'weila,simon,wongway,wongway studio,paulinna')),
        ],
        'dj' => [
            'icon' => 'fa-solid fa-headphones fa-lg',
            'names' => explode(',', env('WEDDING_GROUP_DJ', 'duta')),
        ],
    ],

    'default_icon' => 'fa-solid fa-user fa-lg',
    'anonymous_icon' => 'fa-solid fa-user-secret fa-lg',
    'test_icon' => 'fa-solid fa-terminal fa-lg',

    // "I Spy" scavenger hunt checklist shown as a floating button on the
    // gallery page. Guests tap items off as they spot them during the
    // reception; progress is saved per-device in the browser (no login
    // needed). Edit this list freely — icons are Font Awesome classes.
    'scavenger_hunt' => [
        'enabled' => (bool) env('WEDDING_HUNT_ENABLED', true),
        'title' => env('WEDDING_HUNT_TITLE', 'I Spy — the wedding edition'),
        'subtitle' => env('WEDDING_HUNT_SUBTITLE', 'Tap each one off as you catch it happening today.'),
        'completion_message' => env(
            'WEDDING_HUNT_COMPLETION_MESSAGE',
            "You spied it all! Samuel & Emma can't wait to see your photos."
        ),
        'items' => [
            ['key' => 'grandpa-move', 'label' => 'Ask a grandpa to teach you a move'],
            ['key' => 'three-generations', 'label' => 'Toast with three generations'],
            ['key' => 'improvise-toast', 'label' => 'Improvise a toast at your table'],
            ['key' => 'three-smiles', 'label' => 'Capture three smiles in a row'],
            ['key' => 'newlyweds-table', 'label' => 'Bring the newlyweds to your table'],
            ['key' => 'caught-yourself', 'label' => 'Something you caught yourself'],
            ['key' => 'table-joke', 'label' => 'Tell a joke at another table'],
            ['key' => 'dance-partner', 'label' => 'Switch dance partners with someone'],
            ['key' => 'recreate-photo', 'label' => 'Recreate the photo with someone'],
            ['key' => 'photo-booth', 'label' => 'Put on all the photo booth props'],
        ],
    ],
    'admin_password' => env('WEDDING_ADMIN_PASSWORD', 'change-me'),
];
