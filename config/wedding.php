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
   		 ['key' => 'group-five', 'label' => 'Capture a group photo with five people'],
   		 ['key' => 'cake-cutting', 'label' => 'The cutting of the cake'],
   		 ['key' => 'table-group', 'label' => 'A group shot of you and your tablemates'],
   		 ['key' => 'first-dance-eyes', 'label' => "The newlyweds looking into each other's eyes during the first dance"],
  		 ['key' => 'flowers-closeup', 'label' => 'A close shot of table flowers'],
  		 ['key' => 'newlyweds-kiss', 'label' => 'The newlyweds sharing a sweet kiss'],
   		 ['key' => 'silly-face', 'label' => 'A guest making a silly face for the camera'],
   		 ['key' => 'cake-before-cut', 'label' => 'The wedding cake before it has been cut'],
  		 ['key' => 'something-blue', 'label' => 'Something that represents the "something blue" tradition'],
   		 ['key' => 'three-smiles', 'label' => 'Capture three smiles'],
   		 ['key' => 'same-color', 'label' => 'Find someone wearing the same color as you'],
   		 ['key' => 'wedding-ring', 'label' => 'Capture a wedding ring'],
   		 ['key' => 'flower-arrangement', 'label' => 'Photograph a beautiful flower arrangement'],
   		 ['key' => 'table-number', 'label' => 'Capture a table number'],
   		 ['key' => 'bow-tie', 'label' => 'Find a guest wearing a bow tie'],
   		 ['key' => 'someone-dancing', 'label' => 'Capture someone dancing'],
   		 ['key' => 'heart-pose', 'label' => 'Doing a heart pose with someone'],
   		 ['key' => 'group-same-pose', 'label' => 'Capture a group making the same pose'],
   		 ['key' => 'couple-laughing', 'label' => 'Capture the couple laughing together'],
   		 ['key' => 'invitation-card', 'label' => 'Photo of the invitation card'],
   		 ['key' => 'newlyweds-parents', 'label' => 'Capture the newlyweds with their parents'],
   		 ['key' => 'groomsmen-photo', 'label' => 'Photograph of all the groomsmen'],
   		 ['key' => 'bridesmaids-photo', 'label' => 'Photograph of all the bridesmaids'],
   		 ['key' => 'selfie-groomsman', 'label' => 'A selfie with one of the groomsmen'],
   		 ['key' => 'selfie-bridesmaid', 'label' => 'A selfie with one of the bridesmaids'],
   		 ['key' => 'selfie-newlyweds', 'label' => 'A selfie with the newlyweds'],
   		 ['key' => 'speech', 'label' => 'Someone making a speech'],
	],
    ],
    'admin_password' => env('WEDDING_ADMIN_PASSWORD', 'change-me'),
];
