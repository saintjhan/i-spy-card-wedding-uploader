<!doctype html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/favicon/apple-touch-icon.png') }}">

    <title>Private wedding album</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;1,500&display=swap"
        rel="stylesheet">

    <!-- Same icon set used by config('wedding.icon_groups') elsewhere in the app -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    @php($adminTheme = $currentTheme ?? ['primary' => '#6f7b48', 'accent' => '#87b9e9', 'background' => '#faf8f5'])

    <style>
        :root {
            --admin-primary: {{ $adminTheme['primary'] }};
            --admin-accent: {{ $adminTheme['accent'] }};
            --admin-background: {{ $adminTheme['background'] }};
        }

        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            margin: 0;
            background: color-mix(in srgb, var(--admin-background) 88%, var(--admin-primary) 12%);
            color: color-mix(in srgb, var(--admin-primary) 78%, #28231f);
            font-family: 'DM Sans', sans-serif;
        }

        .wrap {
            max-width: 1050px;
            margin: auto;
            padding: 55px 22px 125px;
        }

        h1 {
            font: 500 48px/1 'Playfair Display', serif;
            margin: 10px 0;
        }

        .muted {
            color: #8c837b;
        }

        .top {
            display: flex;
            justify-content: space-between;
            gap: 28px;
            align-items: flex-start;
            margin-bottom: 40px;
        }

        .actions {
            position: fixed;
            left: 50%;
            bottom: 0;
            z-index: 20;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            grid-template-areas: 'themes guest logout';
            align-items: center;
            width: 100%;
            padding: 8px 10px calc(8px + env(safe-area-inset-bottom));
            transform: translateX(-50%);
            border: 1px solid color-mix(in srgb, var(--admin-primary) 14%, white);
            border-bottom: 0;
            border-radius: 20px 20px 0 0;
            background: white;
            box-shadow: 0 -8px 24px color-mix(in srgb, var(--admin-primary) 12%, transparent);
        }

        .actions form {
            margin: 0;
        }

        .actions .button,
        .actions form,
        .actions form .button {
            width: 100%;
        }

        .actions .button {
            min-height: 58px;
            flex-direction: column;
            gap: 4px;
            padding: 7px 4px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: color-mix(in srgb, var(--admin-primary) 48%, #777);
            font-size: 10px;
            font-weight: 500;
        }

        .actions .button i {
            font-size: 16px;
        }

        .actions .button:hover,
        .actions .button:focus-visible {
            border: 0;
            background: color-mix(in srgb, var(--admin-primary) 10%, transparent);
            color: var(--admin-primary);
        }

        .album-download {
            display: flex;
            width: fit-content;
            margin: 14px 0 0;
            min-height: 42px;
            border: 1px solid var(--admin-primary);
            background: var(--admin-primary);
            color: white;
            box-shadow: 0 8px 18px color-mix(in srgb, var(--admin-primary) 20%, transparent);
        }

        .album-download:hover {
            border-color: var(--admin-accent);
            background: var(--admin-accent);
            color: white;
            transform: translateY(-1px);
        }

        .actions > a:nth-child(1) {
            grid-area: themes;
        }

        .actions > a:nth-child(2) {
            grid-area: guest;
        }

        .actions > form {
            grid-area: logout;
        }

        .top > div:first-child {
            flex: 1;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            border: 1px solid color-mix(in srgb, var(--admin-primary) 24%, transparent);
            background: color-mix(in srgb, var(--admin-background) 82%, white);
            color: color-mix(in srgb, var(--admin-primary) 82%, #28231f);
            padding: 11px 18px;
            border-radius: 999px;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            font-family: 'DM Sans', sans-serif;
        }

        .button:hover {
            border-color: var(--admin-accent);
        }


        /* =========================================
       ADMIN LOGIN
       ========================================= */

        .login {
            max-width: 420px;
            margin: 20vh auto;
            padding: 30px;
            background: white;
            border: 1px solid #e9e2db;
            border-radius: 18px;
            box-shadow: 0 18px 45px #382b2212;
        }

        .login input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd4cc;
            border-radius: 9px;
            margin: 14px 0;
            background: #fff;
            color: #28231f;
            font-family: 'DM Sans', sans-serif;
            outline: none;
        }

        .login input:focus {
            border-color: #b9aaa0;
            box-shadow: 0 0 0 3px rgba(185, 170, 160, .12);
        }

        .error {
            color: #a34f4f;
            font-size: 13px;
            margin-top: -6px;
            margin-bottom: 4px;
        }


        /* =========================================
       LOGIN ACTIONS
       ========================================= */

        .login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            margin-top: 16px;
        }

        .login-actions form {
            margin: 0;
        }

        .login-actions .button {
            min-height: 42px;
        }


        /* =========================================
       GO BACK BUTTON
       ========================================= */

        .admin-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 42px;
            padding: 10px 17px;

            border: 1px solid #ddd4cc;
            border-radius: 999px;

            background: #fff;
            color: #6f6761;

            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;

            text-decoration: none;
            white-space: nowrap;

            transition:
                background .18s ease,
                border-color .18s ease,
                color .18s ease,
                transform .18s ease;
        }

        .admin-back:hover {
            background: #faf7f4;
            border-color: #cbbfb6;
            color: #28231f;
            transform: translateY(-1px);
        }

        .admin-back:active {
            transform: translateY(0);
        }


        /* =========================================
       OPEN PRIVATE ALBUM BUTTON
       ========================================= */

        .login-actions .open-album {
            border-color: #28231f;
            background: #28231f;
            color: #fff;
        }

        .login-actions .open-album:hover {
            border-color: #171411;
            background: #171411;
            transform: translateY(-1px);
        }

        .login-actions .open-album:active {
            transform: translateY(0);
        }


        /* =========================================
       FOLDER GRID
       ========================================= */

        .folder-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 18px;
        }

        .album-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            margin: 24px 0 8px;
        }

        .album-pagination a,
        .album-pagination span {
            color: var(--admin-primary);
            font-size: 13px;
            text-decoration: none;
        }

        .album-pagination a {
            padding: 8px 12px;
            border: 1px solid color-mix(in srgb, var(--admin-primary) 22%, transparent);
            border-radius: 999px;
            background: color-mix(in srgb, var(--admin-background) 80%, white);
        }

        .album-pagination .disabled {
            opacity: .45;
        }

        .album-pagination .current {
            font-weight: 700;
        }

        .folder-card {
            display: block;
            width: 100%;
            padding: 10px 10px 12px;
            border: 0;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px #362b2410;
            cursor: pointer;
            text-align: left;
            font-family: 'DM Sans', sans-serif;
        }

        .folder-caption {
            display: block;
            font-style: italic;
            font-size: 12px;
            color: #6f6761;
            line-height: 1.3;
            margin-top: 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .folder-thumb {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 5;
            background: #ece5dd;
            border-radius: 10px;
            overflow: hidden;
        }

        .folder-thumb img,
        .folder-thumb video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .folder-by {
            display: block;
            margin-top: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: #8c837b;
        }


        a {
            color: inherit;
        }


        /* =========================================
       STORY VIEWER (Instagram-story style folder view)
       ========================================= */

        .story-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: none;
            flex-direction: column;
            background: #000;
        }

        .story-overlay.open {
            display: flex;
        }

        .story-progress {
            display: flex;
            gap: 4px;
            padding: 10px 10px 0;
            flex: none;
        }

        .story-progress-seg {
            flex: 1;
            height: 3px;
            border-radius: 3px;
            background: rgba(255, 255, 255, .3);
            overflow: hidden;
        }

        .story-progress-fill {
            height: 100%;
            width: 0%;
            background: #fff;
        }

        .story-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            flex: none;
        }

        .story-user {
            display: flex;
            flex-direction: column;
            min-width: 0;
            color: #fff;
        }

        .story-user strong {
            font: 500 15px 'Playfair Display', serif;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .story-user span {
            font-size: 12px;
            color: rgba(255, 255, 255, .65);
            margin-top: 2px;
        }

        .story-icons {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: none;
        }

        .story-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 0;
            background: rgba(255, 255, 255, .14);
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }

        .story-icon-btn:hover {
            background: rgba(255, 255, 255, .24);
        }

        .story-icon-btn.danger:hover {
            background: rgba(200, 80, 70, .55);
        }

        .story-stage {
            position: relative;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            min-height: 0;
        }

        .story-spinner {
            position: absolute;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 3px solid rgba(225, 48, 108, .25);
            border-top-color: #e1306c;
            display: none;
            animation: story-spin .8s linear infinite;
        }

        .story-spinner.visible {
            display: block;
        }

        @keyframes story-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .story-media {
            max-width: 100%;
            max-height: 100%;
            display: block;
            object-fit: contain;
            border-radius: 16px;
            padding: 6px;
        }

        .story-nav-zone {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 35%;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            -webkit-touch-callout: none;
            outline: none;
            /* transparent tap targets, left/right of the media */
        }

        .story-nav-left {
            left: 0;
        }

        .story-nav-right {
            right: 0;
        }

        .story-footer {
            flex: none;
            padding: 16px 18px 26px;
            background: linear-gradient(to top, rgba(0, 0, 0, .75), transparent);
            color: #fff;
        }

        .story-footer strong {
            display: block;
            font: 500 17px 'Playfair Display', serif;
            margin-bottom: 4px;
        }

        .story-footer p {
            margin: 0;
            font-size: 14px;
            font-style: italic;
            color: rgba(255, 255, 255, .85);
        }

        .story-likes { width: fit-content; margin-top: 12px; color: rgba(255, 255, 255, .9); font-size: 13px; }
        .story-likes summary { cursor: pointer; list-style: none; }
        .story-likes summary::-webkit-details-marker { display: none; }
        .story-likes > div { margin-top: 8px; max-width: 280px; padding: 9px 12px; border-radius: 12px; background: rgba(255, 255, 255, .14); color: rgba(255, 255, 255, .8); font-size: 12px; }


        /* =========================================
       MOBILE
       ========================================= */

        @media(max-width:600px) {

            .wrap {
                padding: 36px 22px 124px;
            }

            .actions {
                width: 100%;
                border-radius: 18px 18px 0 0;
                padding-right: max(8px, env(safe-area-inset-right));
                padding-left: max(8px, env(safe-area-inset-left));
            }

            .actions .button {
                min-height: 56px;
                font-size: 9px;
            }

            .album-download {
                max-width: 100%;
            }

            .top {
                display: block;
            }

            .actions {
                width: min(100%, 520px);
            }

            h1 {
                font-size: 50px;
            }

            .top > div:first-child {
                width: 100%;
            }

            .folder-grid {
                grid-template-columns: 1fr 1fr;
            }

            .story-nav-zone {
                width: 40%;
            }

            .login-actions {
                gap: 10px;
            }

            .login-actions>*,
            .login-actions form {
                flex: 1;
            }

            .login-actions .button,
            .login-actions .admin-back {
                width: 100%;
            }
        }

        @media(min-width:601px) and (max-width:900px) {
            .wrap {
                padding-right: 32px;
                padding-left: 32px;
            }

            .top {
                gap: 18px;
            }

            .actions {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <main class="wrap">

        @if (!$authorized)

            <section class="login">

                <div class="muted">
                    ADMIN ACCESS
                </div>

                <h1>
                    Photo <i>album</i>
                </h1>

                <p class="muted">
                    Enter the couple's password to view every guest capture.
                </p>

                <form method="post" action="/admin">
                    @csrf

                    <input type="password" name="password" required autofocus placeholder="Album password">

                    @error('password')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="login-actions">

                        <!-- LEFT: GO BACK -->
                        <a href="/" class="admin-back">
                            ← Go Back
                        </a>

                        <!-- RIGHT: PRIMARY ACTION -->
                        <button class="button open-album" type="submit">
                            Login
                        </button>

                    </div>

                </form>

            </section>
        @else
            <div class="top">

                <div>

                    <div class="muted">
                        PRIVATE GALLERY
                    </div>

                    <h1>
                        Your <i>album</i>
                    </h1>

                    <p class="muted">
                        {{ $totalPhotos }} memories from your guests
                    </p>

                    @if ($totalPhotos)
                        <button class="button album-download" id="albumDownload" type="button">
                            <i class="fa-solid fa-download" aria-hidden="true"></i>
                            <span>Download all</span>
                        </button>
                    @endif

                </div>

                <div class="actions">

                    <a class="button" href="{{ route('admin.themes') }}">
                        <i class="fa-solid fa-palette" aria-hidden="true"></i>
                        <span>Themes</span>
                    </a>

                    <a class="button" href="/">
                        <i class="fa-solid fa-house" aria-hidden="true"></i>
                        <span>Guest</span>
                    </a>

                    @if ($authorized)
                        <form method="post" action="/admin/logout" class="logout-action" aria-label="Log out">
                            @csrf
                            <button class="button" type="submit" aria-label="Log out" title="Log out">
                                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                                <span>Log out</span>
                            </button>
                        </form>
                    @endif

                </div>

            </div>

            <!-- FOLDER GRID (default view) -->
            <div id="folderScreen">

                @if (count($folders))
                    <div class="folder-grid" id="folderGrid"></div>

                    @if ($folders->hasPages())
                        <nav class="album-pagination" aria-label="Album pages">
                            @if ($folders->onFirstPage())
                                <span class="disabled" aria-disabled="true">Previous</span>
                            @else
                                <a href="{{ $folders->previousPageUrl() }}">Previous</a>
                            @endif

                            <span class="current">Page {{ $folders->currentPage() }} of {{ $folders->lastPage() }}</span>

                            @if ($folders->hasMorePages())
                                <a href="{{ $folders->nextPageUrl() }}">Next</a>
                            @else
                                <span class="disabled" aria-disabled="true">Next</span>
                            @endif
                        </nav>
                    @endif
                @else
                    <p>
                        No captures yet.
                    </p>
                @endif

            </div>

        @endif

    </main>

    <!-- STORY VIEWER (Instagram-story style single-agent view) -->
    <div class="story-overlay" id="storyOverlay" aria-hidden="true">

        <div class="story-progress" id="storyProgress"></div>

        <div class="story-header">

            <div class="story-user">
                <strong id="storyUserName"></strong>
                <span id="storyUserDate"></span>
            </div>

            <div class="story-icons">
                <a class="story-icon-btn" id="storyDownload" download aria-label="Download">
                    <i class="fa-solid fa-download"></i>
                </a>
                <button class="story-icon-btn danger" id="storyDelete" type="button" aria-label="Delete">
                    <i class="fa-solid fa-trash"></i>
                </button>
                <button class="story-icon-btn" id="storyClose" type="button" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

        </div>

        <div class="story-stage" id="storyStage">
            <div class="story-spinner" id="storySpinner" aria-hidden="true"></div>
            <div class="story-nav-zone story-nav-left" id="storyNavLeft" aria-label="Previous"></div>
            <div class="story-nav-zone story-nav-right" id="storyNavRight" aria-label="Next"></div>
        </div>

        <div class="story-footer">
            <strong id="storyChallenge"></strong>
            <p id="storyCaption"></p>
            <details class="story-likes">
                <summary>♡ <span id="storyLikeCount">0</span> reactions</summary>
                <div id="storyLikeNames">No reactions yet</div>
            </details>
        </div>

    </div>

    @if ($authorized)
        <script>
            const folders = @json($folders->items());
            const albumDownload = document.getElementById('albumDownload');

            albumDownload?.addEventListener('click', async () => {
                albumDownload.disabled = true;
                albumDownload.querySelector('span').textContent = 'Preparing downloads...';

                try {
                    for (const folder of folders) {
                        for (const photo of folder.photos) {
                            const response = await fetch(photo.url);
                            const blobUrl = URL.createObjectURL(await response.blob());
                            const link = document.createElement('a');
                            link.href = blobUrl;
                            link.download = `wedding-capture-${photo.id}.${photo.type === 'video' ? 'mp4' : 'jpg'}`;
                            link.click();
                            URL.revokeObjectURL(blobUrl);
                        }
                    }
                } finally {
                    albumDownload.disabled = false;
                    albumDownload.querySelector('span').textContent = 'Download all';
                }
            });
            const csrfToken = document.querySelector('meta[name=csrf-token]').content;
            const STORY_DURATION_MS = 5000;

            const escapeHtml = s => {
                const d = document.createElement('div');
                d.textContent = s ?? '';
                return d.innerHTML;
            };

            // Keeps folder-tile captions to one uniform line regardless of
            // how long the mission title is (CSS ellipsis alone still lets
            // long titles push the line height differently depending on
            // where the wrap would have happened, so this caps the source
            // string itself).
            const truncateLabel = (text, max = 22) => {
                if (!text) return '';
                return text.length > max ? text.slice(0, max).trimEnd() + '…' : text;
            };

            const mediaMarkup = (photo) =>
                photo.type === 'video' ?
                `<video src="${photo.url}" muted preload="metadata"></video>` :
                `<img src="${photo.url}" alt="Capture by ${escapeHtml(photo.name)}">`;

            // "Aug 4, 6:00 PM" — matches the Instagram-story header format.
            const formatStoryDate = iso => {
                if (!iso) return '';
                const d = new Date(iso);
                if (isNaN(d)) return '';
                return d.toLocaleString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true,
                });
            };

            /* -----------------------------------------------------------
             * Folder grid
             * --------------------------------------------------------- */
            const folderGrid = document.getElementById('folderGrid');

            function renderFolderGrid() {
                if (!folderGrid) return;

                folderGrid.innerHTML = folders.map((folder, index) => `
                    <button class="folder-card ${folder.key === 'blocked' ? 'is-blocked' : ''}" type="button" data-folder="${index}">
                        
                        <div class="folder-thumb">
                            ${mediaMarkup(folder.thumbnail)}
                        </div>
                        <span class="folder-caption" title="${escapeHtml(folder.key === 'blocked' ? 'Blocked' : folder.label)}">${escapeHtml(folder.key === 'blocked' ? 'Blocked' : truncateLabel(folder.label))}</span>
                        <span class="folder-by">BY ${escapeHtml(folder.thumbnail.name)}</span>
                        
                    </button>
                `).join('');
            }

            renderFolderGrid();

            if (folderGrid) {
                folderGrid.addEventListener('click', event => {
                    const card = event.target.closest('.folder-card');
                    if (!card) return;

                    openStory(folders[Number(card.dataset.folder)]);
                });
            }

            /* -----------------------------------------------------------
             * Story viewer (Instagram-story style single-agent view)
             * --------------------------------------------------------- */
            const storyOverlay = document.getElementById('storyOverlay');
            const storyProgress = document.getElementById('storyProgress');
            const storyUserName = document.getElementById('storyUserName');
            const storyUserDate = document.getElementById('storyUserDate');
            const storyStage = document.getElementById('storyStage');
            const storySpinner = document.getElementById('storySpinner');
            const storyChallenge = document.getElementById('storyChallenge');
            const storyCaption = document.getElementById('storyCaption');
            const storyLikeCount = document.getElementById('storyLikeCount');
            const storyLikeNames = document.getElementById('storyLikeNames');
            const storyDownload = document.getElementById('storyDownload');
            const storyDeleteBtn = document.getElementById('storyDelete');
            const storyCloseBtn = document.getElementById('storyClose');
            const storyNavLeft = document.getElementById('storyNavLeft');
            const storyNavRight = document.getElementById('storyNavRight');

            let storyFolder = null;
            let storyIndex = 0;
            let storyTimer = null;
            let reactionTimer = null;

            function buildStoryProgress(count) {
                storyProgress.innerHTML = Array
                    .from({
                        length: count
                    }, () => '<div class="story-progress-seg"><div class="story-progress-fill"></div></div>')
                    .join('');
            }

            const preloadedUrls = new Set();

            // Fetches a photo/video in the background so it's already in the
            // browser cache by the time the guest swipes to it — this is
            // what actually fixes the "slow first load" complaint, since
            // without it every slide starts its download from zero.
            function preloadMedia(photo) {
                if (!photo || preloadedUrls.has(photo.url)) return;
                preloadedUrls.add(photo.url);

                if (photo.type === 'video') {
                    const v = document.createElement('video');
                    v.preload = 'auto';
                    v.muted = true;
                    v.src = photo.url;
                } else {
                    const img = new Image();
                    img.src = photo.url;
                }
            }

            function preloadNeighbors() {
                if (!storyFolder) return;
                preloadMedia(storyFolder.photos[storyIndex + 1]);
                preloadMedia(storyFolder.photos[storyIndex - 1]);
            }

            function renderStorySlide() {
                const photo = storyFolder.photos[storyIndex];

                storyUserName.textContent = photo.name;
                storyUserDate.textContent = formatStoryDate(photo.created_at);

                storyStage.querySelectorAll('.story-media').forEach(el => el.remove());

                // Don't start the auto-advance countdown until the media has
                // actually rendered — otherwise a slow-loading photo can get
                // skipped past before the guest has even seen it.
                clearTimeout(storyTimer);
                storySpinner.classList.add('visible');

                const media = document.createElement(photo.type === 'video' ? 'video' : 'img');
                media.className = 'story-media';

                const onReady = () => {
                    storySpinner.classList.remove('visible');
                    restartStoryTimer();
                };

                if (photo.type === 'video') {
                    media.addEventListener('loadeddata', onReady, {
                        once: true
                    });
                    media.addEventListener('error', onReady, {
                        once: true
                    });
                    media.preload = 'auto';
                    media.autoplay = true;
                    media.muted = false;
                    media.playsInline = true;
                    media.loop = true;
                    media.src = photo.url;
                } else {
                    media.addEventListener('load', onReady, {
                        once: true
                    });
                    media.addEventListener('error', onReady, {
                        once: true
                    });
                    media.alt = `Capture by ${photo.name}`;
                    media.src = photo.url;
                }

                storyStage.appendChild(media);

                storyChallenge.textContent = photo.challenge_label || '';
                storyChallenge.style.display = photo.challenge_label ? '' : 'none';
                storyCaption.textContent = photo.caption || '';
                storyCaption.style.display = photo.caption ? '' : 'none';
                storyLikeCount.textContent = photo.like_count || 0;
                storyLikeNames.textContent = photo.liked_by?.length ? photo.liked_by.join(', ') : 'No reactions yet';
                refreshStoryReactions(photo);

                storyDownload.href = photo.url;

                [...storyProgress.children].forEach((seg, i) => {
                    const fill = seg.querySelector('.story-progress-fill');
                    fill.style.transition = 'none';
                    fill.style.width = i < storyIndex ? '100%' : '0%';
                });

                preloadNeighbors();
            }

            function restartStoryTimer() {
                clearTimeout(storyTimer);

                const fill = storyProgress.children[storyIndex]?.querySelector('.story-progress-fill');
                if (fill) {
                    fill.style.transition = 'none';
                    fill.style.width = '0%';
                    // Force reflow so the transition below actually animates.
                    void fill.offsetWidth;
                    fill.style.transition = `width ${STORY_DURATION_MS}ms linear`;
                    fill.style.width = '100%';
                }

                storyTimer = setTimeout(nextStory, STORY_DURATION_MS);
            }

            function nextStory() {
                if (!storyFolder) return;

                if (storyIndex < storyFolder.photos.length - 1) {
                    storyIndex++;
                    renderStorySlide();
                } else {
                    closeStory();
                }
            }

            function prevStory() {
                if (!storyFolder) return;

                if (storyIndex > 0) {
                    storyIndex--;
                }
                renderStorySlide();
            }

            function openStory(folder) {
                storyFolder = folder;
                storyIndex = 0;
                buildStoryProgress(folder.photos.length);
                storyOverlay.classList.add('open');
                storyOverlay.setAttribute('aria-hidden', 'false');
                renderStorySlide();
            }

            function closeStory() {
                clearTimeout(storyTimer);
                clearInterval(reactionTimer);
                storyOverlay.classList.remove('open');
                storyOverlay.setAttribute('aria-hidden', 'true');
                storyStage.querySelectorAll('.story-media').forEach(el => el.remove());
                storyFolder = null;
            }

            function refreshStoryReactions(photo) {
                clearInterval(reactionTimer);
                const update = () => fetch(`/photo/${photo.id}/like`)
                    .then(response => response.ok ? response.json() : null)
                    .then(result => {
                        if (!result || !storyFolder || storyFolder.photos[storyIndex].id !== photo.id) return;
                        photo.like_count = result.like_count;
                        photo.liked_by = result.liked_by;
                        storyLikeCount.textContent = result.like_count;
                        storyLikeNames.textContent = result.liked_by.length ? result.liked_by.join(', ') : 'No reactions yet';
                    })
                    .catch(() => {});
                update();
                reactionTimer = setInterval(update, 2000);
            }

            storyNavLeft.addEventListener('click', prevStory);
            storyNavRight.addEventListener('click', nextStory);
            storyCloseBtn.addEventListener('click', closeStory);

            storyDownload.addEventListener('click', async event => {
                event.preventDefault();

                if (!storyFolder) return;

                const photo = storyFolder.photos[storyIndex];
                const originalLabel = storyDownload.getAttribute('aria-label');

                storyDownload.setAttribute('aria-label', 'Downloading');
                storyDownload.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(photo.url, {
                        credentials: 'same-origin',
                    });

                    if (!response.ok) {
                        throw new Error(`Download failed with status ${response.status}`);
                    }

                    const blobUrl = URL.createObjectURL(await response.blob());
                    const downloadLink = document.createElement('a');
                    const extension = photo.type === 'video' ? 'mp4' : 'jpg';

                    downloadLink.href = blobUrl;
                    downloadLink.download = `wedding-capture-${photo.id}.${extension}`;
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    downloadLink.remove();
                    URL.revokeObjectURL(blobUrl);
                } catch (error) {
                    console.error('Unable to download story media.', error);
                } finally {
                    storyDownload.removeAttribute('aria-busy');
                    storyDownload.setAttribute('aria-label', originalLabel || 'Download');
                }
            });

            document.addEventListener('keydown', event => {
                if (!storyOverlay.classList.contains('open')) return;

                if (event.key === 'Escape') closeStory();
                if (event.key === 'ArrowLeft') prevStory();
                if (event.key === 'ArrowRight') nextStory();
            });

            function deleteUrlFor(photoId) {
                return '/admin/photo/' + photoId;
            }

            storyDeleteBtn.addEventListener('click', async () => {
                if (!storyFolder) return;

                clearTimeout(storyTimer);

                const photo = storyFolder.photos[storyIndex];
                if (!confirm('Delete this photo? This cannot be undone.')) {
                    restartStoryTimer();
                    return;
                }

                storyDeleteBtn.disabled = true;

                try {
                    const response = await fetch(deleteUrlFor(photo.id), {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            Accept: 'application/json',
                        },
                    });

                    if (!response.ok) throw new Error('Delete request failed');

                    storyFolder.photos.splice(storyIndex, 1);

                    const globalFolder = folders.find(f => f.key === storyFolder.key);
                    if (globalFolder) {
                        globalFolder.photos = globalFolder.photos.filter(p => p.id !== photo.id);
                        globalFolder.count = globalFolder.photos.length;
                        if (globalFolder.photos.length) {
                            globalFolder.thumbnail = globalFolder.photos[0];
                        }
                    }

                    if (!storyFolder.photos.length) {
                        const idx = folders.findIndex(f => f.key === storyFolder.key);
                        if (idx !== -1) folders.splice(idx, 1);

                        renderFolderGrid();
                        closeStory();
                        return;
                    }

                    if (storyIndex >= storyFolder.photos.length) {
                        storyIndex = storyFolder.photos.length - 1;
                    }

                    renderFolderGrid();
                    buildStoryProgress(storyFolder.photos.length);
                    renderStorySlide();
                } catch (error) {
                    console.error(error);
                    alert('Could not delete this photo. Please try again.');
                    restartStoryTimer();
                } finally {
                    storyDeleteBtn.disabled = false;
                }
            });
        </script>
    @endif

</body>

</html>
