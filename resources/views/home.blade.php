@php
    $theme = $wedding['theme'] ?? [];
    $themePrimary = $theme['primary'] ?? '#6f7b48';
    $themeAccent = $theme['accent'] ?? '#87b9e9';
    $themeBackground = $theme['background'] ?? '#faf8f5';
@endphp

<!-- I Spy Wedding Home — home-new1.blade.php -->
<!doctype html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/favicon/apple-touch-icon.png') }}">
    <title>I Spy — {{ strip_tags($wedding['name'] ?? ($wedding['title'] ?? 'Wedding Mission')) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;1,500&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Great+Vibes&family=Montserrat:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/wedding-theme.css') }}">
    <style>
        :root {
            --theme-primary: {{ $themePrimary }};
            --theme-accent: {{ $themeAccent }};
            --theme-background: {{ $themeBackground }};
        }

        .mission {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
            min-height: 186px;
            padding: 18px 18px 16px;
            overflow: hidden;
            border: 1px solid color-mix(in srgb, var(--theme-primary) 20%, var(--theme-background));
            border-radius: 20px;
            background:
                linear-gradient(135deg, color-mix(in srgb, var(--theme-background) 94%, white), var(--theme-background));
            box-shadow: 0 10px 22px color-mix(in srgb, var(--theme-primary) 10%, transparent), inset 0 0 0 1px rgba(255, 255, 255, .5);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .mission::before {
            content: '✦';
            position: absolute;
            top: 12px;
            right: 14px;
            color: color-mix(in srgb, var(--theme-accent) 78%, var(--theme-primary));
            font-size: 15px;
        }

        .mission::after {
            content: '';
            position: absolute;
            right: -54px;
            bottom: -54px;
            width: 90px;
            height: 90px;
            border: 1px solid color-mix(in srgb, var(--theme-accent) 24%, transparent);
            border-radius: 50%;
        }

        .mission:hover,
        .mission:focus-visible {
            transform: translateY(-3px);
            border-color: color-mix(in srgb, var(--theme-primary) 45%, transparent);
            box-shadow: 0 16px 28px color-mix(in srgb, var(--theme-primary) 16%, transparent), inset 0 0 0 1px rgba(255, 255, 255, .65);
        }

        .mission .number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid color-mix(in srgb, var(--theme-accent) 35%, transparent);
            border-radius: 50%;
            background: color-mix(in srgb, var(--theme-accent) 13%, var(--theme-background));
            color: color-mix(in srgb, var(--theme-primary) 78%, #59412f);
            font-size: 18px;
        }

        .mission p {
            position: relative;
            z-index: 1;
            margin: 16px 0 12px;
            color: color-mix(in srgb, var(--theme-primary) 76%, #3d332b);
            font-size: 16px;
            line-height: 1.18;
            flex: 1;
        }

        .mission .capture {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            padding-top: 10px;
            color: color-mix(in srgb, var(--theme-primary) 62%, var(--theme-accent));
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .mission .capture::after {
            content: '→';
            font-size: 12px;
            line-height: 1;
        }

        .mission.done {
            border-color: color-mix(in srgb, var(--theme-primary) 40%, transparent);
            background: linear-gradient(135deg, color-mix(in srgb, var(--theme-primary) 14%, var(--theme-background)), var(--theme-background));
        }

        .mission.done .number {
            background: var(--theme-primary);
            border-color: var(--theme-primary);
            color: var(--theme-background);
        }

        #leaderboard,
        #successLeaderboard {
            position: relative;
            margin-top: 18px;
            padding: 36px 12px 12px;
            border: 1px solid color-mix(in srgb, var(--theme-primary) 28%, transparent);
            border-radius: 24px;
            background:
                radial-gradient(circle at 8% 0%, color-mix(in srgb, var(--theme-accent) 18%, transparent), transparent 28%),
                radial-gradient(circle at 92% 100%, color-mix(in srgb, var(--theme-primary) 12%, transparent), transparent 30%),
                linear-gradient(145deg, color-mix(in srgb, var(--theme-background) 96%, white), var(--theme-background));
            box-shadow: 0 16px 32px rgba(67, 52, 30, .10), inset 0 0 0 5px rgba(255, 255, 255, .42);
        }

        #leaderboard::before,
        #successLeaderboard::before {
            content: '✦  Celebration leaderboard  ✦';
            position: absolute;
            top: 6px;
            left: 0;
            width: 100%;
            color: color-mix(in srgb, var(--theme-primary) 72%, #806040);
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            font-style: italic;
            letter-spacing: .04em;
            text-align: center;
        }

        #leaderboard::after,
        #successLeaderboard::after {
            content: '';
            position: absolute;
            top: 36px;
            left: 18%;
            right: 18%;
        }

        #leaderboard .leader,
        #successLeaderboard .leader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 6px 10px;
            border-bottom: 1px solid color-mix(in srgb, var(--theme-primary) 16%, transparent);
            font-family: 'DM Sans', sans-serif;
            border-radius: 14px;
            margin-bottom: 4px;
            color: color-mix(in srgb, var(--theme-primary) 72%, #332b25);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        #leaderboard .leader:hover,
        #successLeaderboard .leader:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(67, 52, 30, .08);
        }

        #leaderboard .leader:last-child,
        #successLeaderboard .leader:last-child {
            border-bottom: 0;
        }

        #leaderboard .leader-top,
        #successLeaderboard .leader-top {
            color: color-mix(in srgb, var(--theme-primary) 68%, #60451f);
            font-weight: 600;
            background: linear-gradient(90deg, color-mix(in srgb, var(--theme-accent) 30%, transparent), color-mix(in srgb, var(--theme-background) 76%, white));
            box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--theme-accent) 24%, transparent), 0 5px 14px color-mix(in srgb, var(--theme-accent) 14%, transparent);
        }

        #leaderboard .leader[data-rank="2"],
        #successLeaderboard .leader[data-rank="2"] {
            background: color-mix(in srgb, var(--theme-primary) 10%, transparent);
        }

        #leaderboard .leader[data-rank="3"],
        #successLeaderboard .leader[data-rank="3"] {
            background: color-mix(in srgb, var(--theme-accent) 12%, transparent);
        }

        #leaderboard .leader-current,
        #successLeaderboard .leader-current {
            outline: 1px dashed color-mix(in srgb, var(--theme-primary) 52%, transparent);
            outline-offset: -3px;
        }

        #leaderboard .leader span,
        #successLeaderboard .leader span {
            display: inline-flex;
            align-items: baseline;
            gap: 7px;
            min-width: 0;
            line-height: 1.25;
        }

        #leaderboard .leader span:first-child,
        #successLeaderboard .leader span:first-child {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        #leaderboard .leader strong,
        #successLeaderboard .leader strong {
            color: color-mix(in srgb, var(--theme-primary) 72%, #806040);
            font-family: 'Cormorant Garamond', serif;
            font-size: 17px;
            font-weight: 600;
        }

        #leaderboard .leader small,
        #successLeaderboard .leader small {
            color: color-mix(in srgb, var(--theme-primary) 52%, #9b8d7e);
            font-size: 12px;
        }

        #leaderboard .leader b,
        #successLeaderboard .leader b {
            min-width: 42px;
            padding: 6px 8px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--theme-primary) 13%, transparent);
            color: color-mix(in srgb, var(--theme-primary) 78%, #4d5b37);
            font-family: 'Cormorant Garamond', serif;
            font-size: 19px;
            line-height: 1;
            text-align: center;
        }

        #leaderboard .leader[data-rank="1"] b,
        #successLeaderboard .leader[data-rank="1"] b {
            color: color-mix(in srgb, var(--theme-accent) 78%, #8b6418);
            background: color-mix(in srgb, var(--theme-accent) 22%, transparent);
        }

        #leaderboard .leader[data-rank="2"] b,
        #successLeaderboard .leader[data-rank="2"] b {
            color: color-mix(in srgb, var(--theme-primary) 48%, #737a76);
            background: color-mix(in srgb, var(--theme-primary) 10%, transparent);
        }

        #leaderboard .leader[data-rank="3"] b,
        #successLeaderboard .leader[data-rank="3"] b {
            color: color-mix(in srgb, var(--theme-accent) 62%, #8b5a2b);
            background: color-mix(in srgb, var(--theme-accent) 16%, transparent);
        }

        #leaderboard .leader span em,
        #successLeaderboard .leader span em {
            color: color-mix(in srgb, var(--theme-primary) 72%, #806040);
            font-size: 11px;
            font-style: normal;
            letter-spacing: .04em;
        }

        .celebration-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 9999;
        }

        .celebration-overlay .celebration-layer {
            position: absolute;
            inset: 0;
        }

        .celebration-overlay .confetti-piece,
        .celebration-overlay .petal-piece,
        .celebration-overlay .balloon-piece {
            position: absolute;
            top: -12vh;
            left: 0;
            opacity: 0;
            will-change: transform, opacity;
        }

        .celebration-overlay .confetti-piece {
            width: 8px;
            height: 16px;
            border-radius: 2px;
            animation: confettiFall var(--duration, 9s) linear forwards;
            animation-delay: var(--delay, 0s);
            background: var(--tone, var(--theme-accent));
            box-shadow: 0 0 0 1px color-mix(in srgb, var(--tone, var(--theme-accent)) 30%, transparent);
        }

        .celebration-overlay .petal-piece {
            width: 16px;
            height: 22px;
            border-radius: 85% 15% 70% 30% / 60% 35% 65% 40%;
            animation: petalFall var(--duration, 11s) ease-in forwards;
            animation-delay: var(--delay, 0s);
            background:
                radial-gradient(circle at 35% 30%, rgba(255, 255, 255, .7), transparent 35%),
                var(--tone, #e8b8c2);
            transform-origin: center;
        }

        .celebration-overlay .balloon-piece {
            width: 32px;
            height: 42px;
            border-radius: 50% 50% 47% 47%;
            animation: balloonDrift var(--duration, 13s) ease-out forwards;
            animation-delay: var(--delay, 0s);
            background: var(--tone, var(--theme-primary));
            box-shadow:
                inset -7px -9px 0 rgba(0, 0, 0, 0.08),
                inset 5px 5px 0 rgba(255, 255, 255, 0.18);
        }

        .celebration-overlay .balloon-piece::before {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -5px;
            width: 7px;
            height: 7px;
            transform: translateX(-50%) rotate(45deg);
            background: inherit;
        }

        .celebration-overlay .balloon-piece::after {
            content: '';
            position: absolute;
            left: 50%;
            top: calc(100% + 2px);
            width: 1px;
            height: 96px;
            background: rgba(255, 255, 255, .45);
            transform: translateX(-50%);
        }

        .success {
            padding: 18px 14px 34px;
            text-align: center;
            background:
                radial-gradient(circle at top, rgba(223, 205, 160, .18), transparent 34%),
                linear-gradient(180deg, color-mix(in srgb, var(--theme-background) 96%, white), var(--theme-background));
        }

        .success-hero {
            position: relative;
            padding: 6px 4px 10px;
            margin-bottom: 10px;
        }

        .success-crest {
            width: 58px;
            height: 58px;
            margin: 0 auto 10px;
            border-radius: 50%;
            border-style: double;
            display: grid;
            place-items: center;
            color: color-mix(in srgb, var(--theme-background) 92%, white);
            background:
                radial-gradient(circle at 32% 30%, rgba(255, 255, 255, .16), transparent 40%),
                linear-gradient(180deg, color-mix(in srgb, var(--theme-primary) 82%, #1f2411), var(--theme-primary));
            box-shadow:
                0 10px 18px rgba(0, 0, 0, .08),
                inset 0 0 0 2px rgba(255, 255, 255, .18);
        }

        .success-crest i,
        .success-score-icon i {
            font-size: 18px;
            line-height: 1;
            display: block;
        }

        .success-title {
            margin: 0;
            font-size: clamp(28px, 7vw, 48px);
            color: color-mix(in srgb, var(--theme-primary) 74%, #4f5738);
        }

        .success-title .script {
            color: color-mix(in srgb, var(--theme-accent) 76%, #9a6f2a);
        }

        .success-subtitle {
            margin: 6px 0 6px;
            font-family: 'Great Vibes', 'Cormorant Garamond', cursive;
            font-size: clamp(18px, 4vw, 26px);
            color: color-mix(in srgb, var(--theme-accent) 70%, #8a662d);
        }

        .success-divider {
            margin: 0 auto 10px;
            color: color-mix(in srgb, var(--theme-accent) 72%, #b58d3c);
            font-size: 14px;
        }

        .success-meta {
            margin: 0 0 10px;
            font-size: 14px;
            color: color-mix(in srgb, var(--ink) 76%, var(--theme-primary));
        }

        .success-track {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px;
            margin: 0 0 12px;
        }

        .success-track span {
            width: 13px;
            height: 13px;
            border-radius: 50%;
            border: 1px solid color-mix(in srgb, var(--theme-primary) 22%, var(--theme-background));
            background: color-mix(in srgb, var(--theme-background) 82%, white);
        }

        .success-track span.is-on {
            background: var(--theme-primary);
            border-color: var(--theme-primary);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--theme-primary) 12%, transparent);
        }

        .success-keep-going {
            margin: 6px 0 12px;
            font-family: 'Great Vibes', 'Cormorant Garamond', cursive;
            font-size: clamp(18px, 4vw, 24px);
            color: color-mix(in srgb, var(--theme-primary) 72%, #60553d);
        }

        .celebration-card {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            align-items: center;
            text-align: left;
            padding: 12px 14px 10px;
            margin: 0 0 14px;
            border-radius: 16px;
            border: 1px solid color-mix(in srgb, var(--theme-primary) 16%, var(--theme-background));
            background: rgba(255, 255, 255, .82);
            box-shadow: 0 12px 24px rgba(0, 0, 0, .05);
            position: relative;
            overflow: hidden;
        }

        .celebration-card h3 {
            margin: 0 0 8px;
            font-size: 9px;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: color-mix(in srgb, var(--theme-primary) 66%, #7b735f);
        }

        .celebration-card ul {
            margin: 0;
            padding-left: 30px;
        }

        .celebration-card li {
            margin: 5px 0;
            line-height: 1.3;
            font-size: 13px;
            color: color-mix(in srgb, var(--ink) 90%, var(--theme-primary));
        }

        .success-score-card {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 12px 14px;
            margin: 0 0 14px;
            border-radius: 16px;
            border: 1px solid color-mix(in srgb, var(--theme-primary) 16%, var(--theme-background));
            background: rgba(255, 255, 255, .84);
            box-shadow: 0 10px 24px rgba(0, 0, 0, .05);
            text-align: left;
        }

        .success-score-copy small {
            display: block;
            margin-bottom: 2px;
            font-size: 9px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: color-mix(in srgb, var(--theme-primary) 62%, #7c715c);
        }

        .success-score-copy strong {
            display: block;
            font-size: 18px;
            color: color-mix(in srgb, var(--theme-accent) 92%, var(--theme-accent));
            line-height: 1.05;
        }

        .success-score-copy div {
            margin-top: 4px;
            font-size: 15px;
            color: color-mix(in srgb, var(--ink) 82%, var(--theme-primary));
        }

        .success-score-count {
            text-align: center;
            min-width: 78px;
            color: color-mix(in srgb, var(--theme-primary) 72%, #51442c);
        }

        .success-score-count b {
            display: block;
            font-size: 30px;
            line-height: .95;
            font-family: 'Cormorant Garamond', serif;
        }

        .success-score-count small {
            display: block;
            font-size: 10px;
            line-height: 1.1;
        }

        .success-cta {
            margin: 0 0 16px;
        }

        .success-cta .btn {
            margin-top: 0;
            background: linear-gradient(180deg, color-mix(in srgb, var(--theme-accent) 88%, #b0832d), color-mix(in srgb, var(--theme-primary) 22%, var(--theme-accent)));
            color: #fff;
            box-shadow: 0 12px 22px color-mix(in srgb, var(--theme-accent) 28%, transparent);
        }

        @keyframes confettiFall {
            0% {
                opacity: 0;
                transform: translate3d(var(--x, 0), -8vh, 0) rotate(0deg);
            }

            8% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                transform: translate3d(calc(var(--x, 0) + var(--drift, 0px)), 115vh, 0) rotate(780deg);
            }
        }

        @keyframes petalFall {
            0% {
                opacity: 0;
                transform: translate3d(var(--x, 0), -12vh, 0) rotate(0deg) scale(.92);
            }

            12% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                transform: translate3d(calc(var(--x, 0) + var(--drift, 0px)), 115vh, 0) rotate(520deg) scale(1);
            }
        }

        @keyframes balloonDrift {
            0% {
                opacity: 0;
                transform: translate3d(var(--x, 0), 110vh, 0) scale(.85);
            }

            10% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                transform: translate3d(calc(var(--x, 0) + var(--drift, 0px)), -22vh, 0) scale(1);
            }
        }

    </style>


</head>

<body> @php
    $hunt = $wedding['scavenger_hunt'] ?? config('wedding.scavenger_hunt');
    $items = $hunt['items'] ?? [];
    $base = '';
@endphp <main class="app">
        <section class="screen welcome active" id="welcome">
            <div>
                <div class="eyebrow">The secret mission · Agent no. <span id="agentNo">?</span></div>
                <h1>Welcome, <span class="script">agent</span></h1>
                <p class="muted">Before you start, tell us your name. It will sign each of your captures.</p>
                <form id="startForm"><label class="label" for="guestName">Your name</label><input class="field"
                        id="guestName" maxlength="100" placeholder="Anna, George, Auntie Carmen…" required
                        autocomplete="name"><button class="btn" type="submit">Start the mission →</button>
                    <div class="error" id="startError"></div>
                </form>
                <p class="privacy">Only the couple will see what you capture.</p>
            </div>
        </section>

        <section class="screen" id="missions">
            <div class="topline">
                <div class="eyebrow">I Spy · Wedding edition</div>
                <div class="eyebrow">Agent <span id="missionAgentNo"></span></div>
            </div>
            <h2>Your <span class="script">mission</span></h2>
            <p class="muted">Pick a scene and capture it during the wedding. Complete them all.</p>
            <div class="progress-copy"><span id="score">0</span> / {{ count($items) }} captured</div>
            <div class="progress"><span id="progressBar" style="width:0"></span></div>
            <div class="admin-access guest-lounge-card">
                <a class="admin-link" href="{{ route('guests.album') }}" aria-label="Shared album guest lounge">
                    <span class="admin-icon" aria-hidden="true">♢</span>
                    <span class="guest-lounge-thumbs">
                        @forelse ($latestPhotos as $latestPhoto)
                            <img src="{{ $latestPhoto['url'] }}" alt="Latest guest capture">
                        @empty
                            <i class="fa-solid fa-images" aria-hidden="true"></i>
                        @endforelse
                    </span>
                    <span class="admin-copy">
                        <strong>Shared album</strong>
                        <small>{{ $guestPhotoCount }} photos and counting</small>
                    </span>
                    <span class="admin-arrow" aria-hidden="true">→</span>
                </a>
            </div>
            <div class="mission-grid">
                @foreach ($items as $index => $item)
                    <button class="mission" data-key="{{ $item['key'] }}" data-label="{{ $item['label'] }}"><span
                            class="number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><span
                            class="done-dot">✓</span>
                        <p>{{ $item['label'] }}</p><span class="capture">Capture</span>
                    </button>
                    @if ($index === min(5, count($items) - 1))
            </div><button class="wide-card toggle" data-target="leaderboard"><span>♮ &nbsp; Agent
                    leaderboard</span><b>›</b></button>
            <div class="drawer" id="leaderboard"></div>
            <button class="wide-card toggle" data-target="photos"><span>▧ &nbsp; Your photos</span><b
                    id="photoCount">0</b></button>
            <div class="drawer" id="photos">
                <div class="thumbs" id="photoGrid"></div>
            </div>
            <div class="mission-grid">
                @endif
                @endforeach
            </div>
            <div class="admin-access guest-lounge-card">
                <a class="admin-link" href="{{ route('guests.album') }}" aria-label="Shared album guest lounge">
                    <span class="admin-icon" aria-hidden="true">♢</span>
                    <span class="admin-copy">
                        <strong>Explore the guest lounge</strong>
                        <small>{{ $guestPhotoCount }} photos and counting</small>
                    </span>
                    <span class="admin-arrow" aria-hidden="true">→</span>
                </a>
            </div>
        </section>

        <section class="screen" id="upload">
            <div class="upload-head"><button class="back" id="back">‹</button>
                <div class="scene-chip"><small>Your scene</small><strong id="sceneLabel"></strong></div>
            </div>
            <div class="upload-title">
                <h2>Show it</h2>
                <p class="muted">Upload a photo or video. You can add several.</p>
            </div>
            <form id="uploadForm">

                <div class="upload-visual-area">

                    <label class="drop" for="file" id="uploadPicker">
                        <span class="camera">⌾</span>
                        <strong>Take or choose photo · video</strong>
                        <small>Tap here to open your camera or library</small>

                        <input id="file" name="files" type="file"
                            accept="image/jpeg,image/png,image/heic,image/heif,video/*" required>
                    </label>

                    <div class="selected" id="selected"></div>

                </div>
                <div class="caption"><span class="label">Signed by <b id="signedBy"></b></span>
                    <textarea id="caption" maxlength="500" placeholder="A few words for the couple… (optional)"></textarea>
                </div>
                <div class="error" id="error"></div><button class="btn" id="send" type="submit"
                    disabled>Send</button>
            </form>
        </section>

        <section class="screen success" id="success">
            <div class="celebration-overlay" id="celebrationOverlay" aria-hidden="true">
                <div class="celebration-layer" id="celebrationLayer"></div>
            </div>
            <div class="success-hero">
                <div class="success-crest" aria-hidden="true">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <h2 class="success-title">Memory <span class="script">captured</span></h2>
                <div class="success-divider" aria-hidden="true">❤</div>
                <p class="success-meta"><span id="successScore">1</span> of {{ count($items) }} memories captured</p>
                <div class="success-track" id="steps"></div>
                <div class="success-keep-going">Keep the celebration going ✦</div>
            </div>
            <div class="celebration-card">
                <div>
                    <h3>Keep the celebration going</h3>
                    <ul id="remaining"></ul>
                </div>
            </div>
            <div class="success-score-card">
                <div class="success-score-copy">
                    <strong id="rankText">Mission updated</strong>
                    <div id="successName">Jeyr Siaboc</div>
                </div>
                <div class="success-score-count"><b id="rankScore">2</b><small>memories<br>captured</small></div>
            </div>
            <div class="success-cta"><button class="btn" id="next">Capture another memory</button></div>
            <div class="drawer open" id="successLeaderboard"></div>
        </section>

    </main>
    <div class="lightbox" id="lightbox" aria-hidden="true"><button class="lightbox-close" id="lightboxClose"
            aria-label="Close enlarged photo">×</button>
        <div id="lightboxContent"></div>
    </div>
    <!-- Live mission scanner. The upload/AI workflow stays unchanged; this is only its visual processing state. -->
    <div class="mission-scanner-overlay" id="missionScannerOverlay" aria-hidden="true">
        <div class="mission-scanner-modal" role="status" aria-live="polite" aria-labelledby="missionScannerTitle">
            <div class="mission-scanner-matrix" aria-hidden="true">
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
                <div class="mission-matrix-stream"></div>
            </div>
            <p class="mission-scanner-kicker">Mission Report</p>
            <h2 class="mission-scanner-title" id="missionScannerTitle">Scanning Scene</h2>
            <div class="mission-scanner-agent" aria-hidden="true">
                <div class="mission-scanner-corners"></div>
                <div class="mission-scanner-scanline"></div>
                <img class="mission-scanner-agent-image" src="{{ asset('img/agent-scan.png') }}" alt="">
            </div>
            <div class="mission-scanner-status">
                <div class="mission-scanner-target" aria-hidden="true"><span></span></div>
                <div class="mission-scanner-status-label">Status</div>
                <div class="mission-scanner-status-row">
                    <div class="mission-scanner-message" id="scanMessage">Analyzing scene...</div>
                    <div class="mission-scanner-percent" id="scanPercent">0%</div>
                </div>
                <div class="mission-scanner-progress" id="scanProgress" aria-hidden="true"></div>
                <div class="mission-scanner-status-sub" id="scanSubMessage">Our agents are reviewing the photo for
                    important details.</div>
            </div>
            <div class="mission-scanner-footer">
                <span class="mission-scanner-camera" aria-hidden="true"></span>
                <span>PLEASE WAIT</span>
                <span class="mission-scanner-dots" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            </div>
        </div>
    </div>


    <!-- Verification success modal: shown after AI confirms challenge_met === true. -->
    <div class="success-verification-overlay" id="successVerificationOverlay" aria-hidden="true">
        <div class="success-verification-modal" role="status" aria-live="polite"
            aria-labelledby="successVerificationTitle">
            <div class="success-verification-matrix" aria-hidden="true">
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
                <div class="success-matrix-stream"></div>
            </div>

            <p class="success-verification-kicker">Mission Report</p>
            <h2 class="success-verification-title" id="successVerificationTitle">
                Verification Success
            </h2>
            <p class="success-verification-subtitle">&gt; MISSION MATCH CONFIRMED &lt;</p>

            <div class="success-verification-agent" aria-hidden="true">
                <div class="success-verification-corners"></div>
                <div class="success-verification-radar"></div>
                <img src="{{ asset('img/agent-success.png') }}" alt="">
                <div class="success-verification-complete-badge">Verified</div>
            </div>

            <div class="success-verification-status">
                <div class="success-verification-target" aria-hidden="true"><span></span></div>
                <div class="success-verification-status-label">Status</div>
                <div class="success-verification-status-row">
                    <div class="success-verification-message">Mission match confirmed</div>
                    <div class="success-verification-percent" id="successVerificationPercent">100%</div>
                </div>
                <div class="success-verification-progress" aria-hidden="true">
                    <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
                    <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
                </div>
                <div class="success-verification-status-sub">Mission objective matched successfully.</div>
            </div>

            <div class="success-verification-footer">
                <span class="success-verification-check" aria-hidden="true">✓</span>
                <span>MISSION VERIFIED • COMPLETE</span>
                <span class="success-verification-dots" aria-hidden="true"><i></i><i></i><i></i></span>
            </div>
        </div>
    </div>

    <!-- Verification failed modal: reason is populated from the real AI result. -->
    <div class="verification-overlay" id="verificationOverlay" aria-hidden="true">
        <div class="verification-modal" role="dialog" aria-modal="true" aria-labelledby="verificationTitle">
            <button class="verification-close" id="verificationClose" type="button"
                aria-label="Close verification failed message">×</button>

            <div class="verification-content">
                <p class="verification-kicker">Mission report</p>

                <h2 class="verification-title" id="verificationTitle">
                    Verification Failed
                </h2>



                <div class="verification-agent" aria-hidden="true">
                    <div class="verification-scanlines"></div>
                    <img src="{{ asset('img/agent-search.png') }}" alt="">
                </div>

                <div class="verification-reason-box">
                    <span class="verification-target" aria-hidden="true"></span>
                    <span class="verification-reason-label">Reason</span>
                    <p class="verification-reason" id="verificationReason"></p>
                </div>

                <button class="verification-try" id="tryAnotherPhoto" type="button">
                    <span class="verification-camera-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path
                                d="M8.2 6.5 9.5 4h5l1.3 2.5H19a2 2 0 0 1 2 2v8.5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8.5a2 2 0 0 1 2-2h3.2Z" />
                            <circle cx="12" cy="12.5" r="3.4" />
                        </svg>
                    </span>
                    <span>Try another photo</span>
                </button>
            </div>
        </div>

    </div>

    <script>
        const missions = @json($items),
            base = @json($base),
            csrf = document.querySelector('meta[name=csrf-token]')
            .content; /*      * Image upload limits.      *      * 15 MB is intentionally generous for high-quality      * iPhone and other modern phone photos.      */
        const MAX_IMAGE_SIZE = 15 * 1024 * 1024;
        const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/heic', 'image/heif'];
        const storage = {
            get(key) {
                try {
                    return localStorage.getItem(key) || ''
                } catch (e) {
                    return ''
                }
            },
            set(key, value) {
                try {
                    localStorage.setItem(key, value)
                } catch (e) {}
            },
            remove(key) {
                try {
                    localStorage.removeItem(key)
                } catch (e) {}
            }
        };
        const state = {
            name: storage.get('ispy_name'),
            token: storage.get('ispy_token'),
            completed: new Set(),
            photos: [],
            leaders: [],
            active: null
        };
        const $ = id => document.getElementById(id);

        function show(id) {
            document.querySelectorAll('.screen').forEach(x => x.classList.remove('active'));
            $(id).classList.add('active');
            scrollTo(0, 0);
        }

        function makeToken() {
            if (window.crypto && window.crypto.getRandomValues) {
                const a = new Uint8Array(32);
                window.crypto.getRandomValues(a);
                return [...a].map(x => x.toString(16).padStart(2, '0')).join('')
            }
            return Array.from({
                length: 64
            }, () => Math.floor(Math.random() * 16).toString(16)).join('')
        }

        function render() {
            const n = state.completed.size;
            $('score').textContent = n;
            $('progressBar').style.width = (n / missions.length * 100) + '%';
            document.querySelectorAll('.mission').forEach(x => {
                x.classList.toggle('done', state.completed.has(x.dataset.key));
            });
            $('photoCount').textContent = state.photos.length;
            $('photoGrid').innerHTML = state.photos.map((p, i) =>
                `<button class="thumb" type="button" data-photo="${i}" aria-label="Enlarge your capture">     ${       p.type==='video'         ? `<video src="${p.url}" muted preload="metadata"></video>`         : `<img src="${p.url}" alt="Your capture">`     }   </button>`
            ).join('');
            $('leaderboard').innerHTML = state.leaders.length ? state.leaders.map((l, i) =>
                `<div class="leader${i === 0 ? ' leader-top' : ''}${l.is_current ? ' leader-current' : ''}" data-rank="${i+1}">         <span><strong>${String(i+1).padStart(2,'0')}</strong>           ${escapeHtml(l.guest_name)}           <small> · Agent ${escapeHtml(l.agent_code)}</small>           ${l.is_current ? '<em>· you</em>' : ''}         </span>         <b>${l.score}</b>       </div>`
            ).join('') : '<p class="muted">Be the first agent on the board.</p>';
            $('successLeaderboard').innerHTML = $('leaderboard').innerHTML;
        }

        function escapeHtml(s) {
            const d = document.createElement('div');
            d.textContent = s;
            return d.innerHTML
        }
        async function refresh(photoId = null) {
            if (!state.token) return null;

            let statusUrl = base + '/mission/status?guest_token=' + encodeURIComponent(state.token);

            if (photoId) {
                statusUrl += '&photo_id=' + encodeURIComponent(photoId);
            }

            const r = await fetch(statusUrl, {
                headers: {
                    Accept: 'application/json'
                }
            });
            if (!r.ok) return null;
            const d = await r.json();
            state.completed = new Set(d.completed || []);
            state.photos = d.photos || [];
            state.leaders = d.leaders || [];
            render();
            return d;
        }

        function agentCode() {
            return state.token.slice(0, 4).toUpperCase()
        }

        function setAgentDetails() {
            $('signedBy').textContent = state.name;
            $('successName').textContent = state.name;
            $('missionAgentNo').textContent = agentCode()
        }

        function begin() {
            try {
                state.name = $('guestName').value.trim();
                if (!state.name) return;
                state.token = state.token || makeToken();
                storage.set('ispy_name', state.name);
                storage.set('ispy_token', state.token);
                setAgentDetails();
                show('missions');
                refresh();
            } catch (error) {
                $('startError').textContent = 'Could not start the mission. Please refresh and try again.';
                console.error(error);
            }
        }
        $('startForm').addEventListener('submit', e => {
            e.preventDefault();
            begin();
        });
        document.querySelectorAll('.mission').forEach(x => {
            x.onclick = () => {
                state.active = {
                    key: x.dataset.key,
                    label: x.dataset.label
                }; /*              * Always completely reset the upload screen when              * starting a new challenge.              */
                stopMissionScanner();
                const visualArea = document.querySelector('.upload-visual-area');
                if (visualArea) {
                    visualArea.classList.remove('scanning');
                }
                $('sceneLabel').textContent = state.active.label;
                $('file').value = '';
                $('caption').value = '';
                $('error').textContent =
                    ''; /*              * Restore the normal upload area.              *              * The scanner replaces the contents of #selected              * while AI verification is running.              */
                $('selected').innerHTML =
                    ''; /*              * No file is selected after entering a new challenge,              * so Send must remain disabled until a valid file is chosen.              */
                $('send').disabled = true;
                $('send').textContent =
                    'Send'; /*              * Remove the processing/loading state.              */
                $('uploadForm').classList.remove(
                    'loading'); /*              * Make sure the upload form itself is visible.              */
                $('uploadForm').style.display =
                    ''; /*              * Make sure the file chooser/drop zone is visible.              */
                const drop = document.querySelector('.drop');
                if (drop) {
                    drop.style.display = '';
                } /*              * Make sure the caption area is visible.              */
                const caption = document.querySelector('.caption');
                if (caption) {
                    caption.style.display = '';
                } /*              * Make sure the Send button is visible.              */
                $('send').style.display = ''; /*              * Finally enter the upload screen.              */
                show('upload');
            };
        });
        $('back').onclick = () => show('missions');
        $('file').onchange = e => {
            const file = e.target.files[0];
            if (!file) {
                $('selected').textContent = '';
                $('send').disabled = true;
                return;
            } /*          * Validate immediately when the guest selects the file.          *          * This gives the guest feedback before any upload          * or AI processing begins.          */
            const validation = validateUploadFile(file);
            if (!validation.valid) {
                $('file').value = '';
                $('selected').textContent = '';
                $('error').textContent = validation.message;
                $('send').disabled = true;
                return;
            }
            $('error').textContent = '';
            $('selected').textContent = file.name;
            $('send').disabled = false;
        }; /*      * Validate the selected image before uploading.      *      * This is intentionally client-side so the guest receives      * an immediate and friendly error for oversized files.      *      * The Laravel server should also enforce the same limit      * separately for security.      */
        function validateUploadFile(file) {
            if (!file) {
                return {
                    valid: false,
                    message: 'Please select a photo or video first.'
                };
            }
            const fileName = file.name.toLowerCase();
            const mimeType = (file.type || '')
                .toLowerCase(); /*          * VIDEO          *          * Keep the existing video upload behavior.          * Videos are not subjected to the 15 MB image limit here.          */
            if (mimeType.startsWith('video/') || fileName.match(/\.(mp4|mov|webm|avi|m4v)$/i)) {
                return {
                    valid: true,
                    type: 'video'
                };
            } /*          * IMAGE          *          * Supported high-quality phone image formats.          */
            const imageExtensionAllowed = fileName.endsWith('.jpg') || fileName.endsWith('.jpeg') || fileName.endsWith(
                '.png') || fileName.endsWith('.heic') || fileName.endsWith('.heif');
            const imageMimeAllowed = ALLOWED_IMAGE_TYPES.includes(mimeType);
            if (!imageMimeAllowed && !imageExtensionAllowed) {
                return {
                    valid: false,
                    message: 'Please choose a JPG, JPEG, PNG, HEIC, HEIF photo, or a video.'
                };
            } /*          * 15 MB maximum applies to IMAGES.          *          * This is generous enough for high-quality          * iPhone and modern smartphone photos.          */
            if (file.size > MAX_IMAGE_SIZE) {
                const sizeMB = file.size / (1024 * 1024);
                return {
                    valid: false,
                    message: `This photo is ${sizeMB.toFixed(1)} MB. ` + `The maximum photo size is 15 MB. ` +
                        `Please choose a smaller photo.`
                };
            }
            return {
                valid: true,
                type: 'image'
            };
        }

        /*
         * The upload endpoint returns the exact photo ID. Poll
         * /mission/status with that ID so the backend returns the state of
         * this exact upload, even if another guest uploads a photo at the
         * same time.
         */
        async function waitForAnalysis(photoId, maxAttempts = 45) {
            for (let attempt = 0; attempt < maxAttempts; attempt++) {
                const data = await refresh(photoId);
                if (data && data.latest_upload) {
                    const latest = data
                        .latest_upload; /*                  * The backend has already scoped this response to photoId.                  */
                    if (Number(latest.id) === Number(photoId)) {
                        if (latest.ai_status === 'completed') {
                            return latest;
                        }
                        if (latest.ai_status === 'failed') {
                            throw new Error(latest.error || 'The photo could not be analyzed. Please try again.');
                        }
                    }
                } /*              * Wait one second before checking again.              */
                await new Promise(resolve => setTimeout(resolve, 1000));
            }
            /*
             * The upload itself already succeeded and is saved — only the
             * AI verdict is late. Mark this distinctly so the caller can
             * show a reassuring "still processing" state instead of a
             * generic error, and avoid implying the guest should retry.
             */
            const timeoutError = new Error(
                'Your photo was saved! It\'s taking a little longer than usual to verify — ' +
                'no need to re-upload, just check your mission page again in a moment.'
            );
            timeoutError.isTimeout = true;
            throw timeoutError;
        } /*      * Display the mission scanner while AI is working.      */
        function showProcessing() {
            $('send').disabled = true;
            $('send').innerHTML = '<span class="ai-spinner"></span> VERIFYING...';
            $('send').setAttribute('aria-busy', 'true');
            $('uploadForm').classList.add('loading');
            $('error').textContent = '';

            const overlay = $('missionScannerOverlay');
            const progress = $('scanProgress');
            if (progress) {
                progress.innerHTML = Array.from({
                    length: 20
                }, () => '<i></i>').join('');
            }

            overlay.classList.add('open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            startMissionScanner();
        }

        function hideProcessing() {
            stopMissionScanner();
            const hasFile = !!$('file').files[0];
            $('send').disabled = !hasFile;
            $('send').textContent = 'Send';
            $('send').removeAttribute('aria-busy');
            $('uploadForm').classList.remove('loading');

            const overlay = $('missionScannerOverlay');
            if (overlay) {
                overlay.classList.remove('open');
                overlay.setAttribute('aria-hidden', 'true');
            }

            if (!$('verificationOverlay').classList.contains('open')) {
                document.body.style.overflow = '';
            }
        }

        /* Hacker-style Matrix rain: one changing character per row, many independent columns. */
        (function initMissionMatrixRain() {
            const streams = document.querySelectorAll('.mission-matrix-stream');
            if (!streams.length) return;

            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%&*+=<>?/';
            const rowCount = 28;

            function randomChar() {
                return chars[Math.floor(Math.random() * chars.length)];
            }

            streams.forEach((stream, columnIndex) => {
                for (let i = 0; i < rowCount; i++) {
                    const span = document.createElement('span');
                    span.textContent = randomChar();
                    stream.appendChild(span);
                }

                // Each column has its own character-refresh rhythm so the rain never looks static.
                const refresh = () => {
                    const rows = stream.querySelectorAll('span');
                    const changes = Math.max(3, Math.floor(rows.length * 0.22));
                    for (let i = 0; i < changes; i++) {
                        const row = rows[Math.floor(Math.random() * rows.length)];
                        row.textContent = randomChar();
                    }
                };

                setInterval(refresh, 85 + (columnIndex % 5) * 24);
            });
        })();

        let missionScannerTimer = null;
        let missionScannerPercent = 0;

        function startMissionScanner() {
            stopMissionScanner();
            missionScannerPercent = 0;

            const stages = [{
                    message: 'Initializing scan...',
                    sub: 'Establishing visual analysis systems.'
                },
                {
                    message: 'Scanning scene...',
                    sub: 'Our agents are locating important details.'
                },
                {
                    message: 'Detecting subjects...',
                    sub: 'Identifying people, objects, and composition.'
                },
                {
                    message: 'Analyzing scene...',
                    sub: 'Our agents are reviewing the photo for important details.'
                },
                {
                    message: 'Reading visual details...',
                    sub: 'Cross-checking the scene against the mission objective.'
                },
                {
                    message: 'Verifying mission...',
                    sub: 'Checking the photo against the mission requirements.'
                },
                {
                    message: 'Cross-checking evidence...',
                    sub: 'Comparing detected details with the mission criteria.'
                },
                {
                    message: 'Finalizing report...',
                    sub: 'Preparing the final mission verification.'
                }
            ];

            let stageIndex = 0;
            const messageEl = $('scanMessage');
            const subEl = $('scanSubMessage');
            const progressEl = $('scanProgress');
            const percentEl = $('scanPercent');
            if (!messageEl || !subEl || !progressEl || !percentEl) return;

            messageEl.textContent = stages[0].message;
            subEl.textContent = stages[0].sub;
            percentEl.textContent = '0%';

            missionScannerTimer = setInterval(() => {
                if (!messageEl || !subEl || !progressEl || !percentEl) {
                    stopMissionScanner();
                    return;
                }

                if (missionScannerPercent < 50) {
                    missionScannerPercent += 8;
                } else if (missionScannerPercent < 80) {
                    missionScannerPercent += 5;
                } else if (missionScannerPercent < 95) {
                    missionScannerPercent += 2;
                }

                missionScannerPercent = Math.min(missionScannerPercent, 95);
                const activeBlocks = Math.ceil((missionScannerPercent / 100) * 20);
                progressEl.querySelectorAll('i').forEach((block, index) => {
                    block.classList.toggle('active', index < activeBlocks);
                });
                percentEl.textContent = missionScannerPercent + '%';

                stageIndex = (stageIndex + 1) % stages.length;
                messageEl.textContent = stages[stageIndex].message;
                subEl.textContent = stages[stageIndex].sub;
            }, 500);
        }

        function stopMissionScanner() {
            if (missionScannerTimer) {
                clearInterval(missionScannerTimer);
                missionScannerTimer = null;
            }
        }

        $('uploadForm').addEventListener('submit', async e => {
            e.preventDefault();
            const file = $('file').files[0];
            if (!file) {
                $('send').disabled = true;
                $('error').textContent = 'Please select a photo or video first.';
                return;
            } /* Never allow a second scanner/upload to start without a file. */
            if ($('send').disabled) {
                return;
            } /*          * Validate BEFORE showing the scanner.          *          * This prevents an oversized image from ever entering          * the upload / n8n / OpenAI pipeline.          */
            const validation = validateUploadFile(file);
            if (!validation.valid) {
                $('error').textContent = validation.message;
                hideProcessing();
                return;
            }
            showProcessing();
            const fd = new FormData();
            fd.append('files', file);
            fd.append('name', state.name);
            fd.append('guest_token', state.token);
            fd.append('challenge_key', state.active.key);
            fd.append('caption', $('caption').value);
            try {
                /*              * Step 1:              * Upload the photo.              */
                const r = await fetch(base + '/upload', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        Accept: 'application/json'
                    },
                    body: fd
                });
                const d = await r.json();
                if (!r.ok) {
                    throw new Error(d.message || 'Upload failed');
                }
                /*
                 * The upload endpoint returns the exact database ID of the
                 * photo that was just created. Keep that ID and use it for
                 * the entire verification flow instead of guessing which
                 * upload is the latest.
                 */
                const photoId = d.photo_id;

                if (!photoId) {
                    throw new Error('Upload succeeded, but the uploaded photo could not be identified.');
                }

                /*
                 * Step 2:
                 * Wait until AI finishes analyzing this exact photo.
                 * waitForAnalysis() returns the exact analyzed photo record.
                 */
                const result = await waitForAnalysis(photoId);

                /*
                 * Step 3:
                 * Refresh the mission UI state after verification, but do
                 * not use "latest_upload" as the result of this upload.
                 * The result above is tied to photoId.
                 */
                await refresh();

                /*
                 * IMPORTANT:
                 * Only show the success screen if AI explicitly says
                 * challenge_met === true.
                 */
                if (result.challenge_met === true) {
                    /*
                     * IMPORTANT:
                     * The scanner overlay must be fully hidden before the
                     * success-verification modal appears. stopMissionScanner()
                     * only stops its timer; hideProcessing() removes the overlay.
                     */
                    hideProcessing();
                    showVerificationSuccess();
                } else {
                    /*                  * The image was analyzed successfully,                  * but it did NOT satisfy the challenge.                  */
                    hideProcessing();
                    showFailedChallenge(result.challenge_reason);
                }
            } catch (err) {
                console.error('Upload/AI processing error:', err);
                hideProcessing();
                if (err && err.isTimeout) {
                    /*
                     * The photo was saved and is still being checked in the
                     * background — reuse the existing verification modal so
                     * this feels like part of the normal flow, not a broken
                     * app, and doesn't imply the guest needs to retry.
                     */
                    showFailedChallenge(err.message);
                } else {
                    $('error').textContent = (err && err.message) ||
                        'Something went wrong while checking your photo. Please try again.';
                }
            }
        });
        /*
         * Show the dedicated success-verification state after the AI confirms
         * challenge_met === true. The success screen itself is delayed by 5 seconds.
         */
        let successVerificationTimer = null;

        function initSuccessVerificationMatrix() {
            const streams = document.querySelectorAll('.success-matrix-stream');
            if (!streams.length) return;

            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%&*+=<>?/';
            const rowCount = 24;

            streams.forEach((stream, columnIndex) => {
                if (stream.childElementCount) return;

                for (let i = 0; i < rowCount; i++) {
                    const span = document.createElement('span');
                    span.textContent = chars[Math.floor(Math.random() * chars.length)];
                    span.style.opacity = (0.20 + Math.random() * 0.72).toFixed(2);
                    stream.appendChild(span);
                }

                setInterval(() => {
                    const rows = stream.querySelectorAll('span');
                    const changes = Math.max(3, Math.floor(rows.length * .25));

                    for (let i = 0; i < changes; i++) {
                        rows[Math.floor(Math.random() * rows.length)].textContent =
                            chars[Math.floor(Math.random() * chars.length)];
                    }
                }, 90 + (columnIndex % 5) * 24);
            });
        }

        function showVerificationSuccess() {
            const overlay = $('successVerificationOverlay');
            if (!overlay) {
                success();
                return;
            }

            if (successVerificationTimer) {
                clearTimeout(successVerificationTimer);
                successVerificationTimer = null;
            }

            initSuccessVerificationMatrix();

            const percent = $('successVerificationPercent');
            if (percent) percent.textContent = '100%';

            overlay.classList.add('open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            /*
             * Keep this state visible for exactly 5 seconds, then continue
             * to the existing Scene Captured screen.
             */
            successVerificationTimer = setTimeout(() => {
                successVerificationTimer = null;
                closeSuccessVerification();
                success();
            }, 5000);
        }

        function closeSuccessVerification() {
            if (successVerificationTimer) {
                clearTimeout(successVerificationTimer);
                successVerificationTimer = null;
            }

            const overlay = $('successVerificationOverlay');
            if (overlay) {
                overlay.classList.remove('open');
                overlay.setAttribute('aria-hidden', 'true');
            }

            document.body.style.overflow = '';
        }

        /*      * Show a clear failure state instead of pretending      * that the challenge was completed.      */
        function showFailedChallenge(reason) {
            hideProcessing();
            const overlay = $('verificationOverlay');
            const reasonEl = $('verificationReason');
            reasonEl.textContent = (typeof reason === 'string' && reason.trim()) ? reason.trim() :
                'The photo does not appear to satisfy this challenge.'; /*          * Remove the old inline error.          */
            $('error').textContent = ''; /*          * Show spy verification report.          */
            overlay.classList.add('open');
            overlay.setAttribute('aria-hidden',
                'false'); /*          * Prevent the page behind the modal from scrolling.          */
            document.body.style.overflow = 'hidden';
        }

        function closeVerificationModal() {
            const overlay = $('verificationOverlay');
            overlay.classList.remove('open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = ''; /*          * Reset uploader.          */
            $('file').value = '';
            $('selected').textContent = '';
            $('caption').value = '';
            $('error').textContent = '';
            hideProcessing
                (); /*          * Make sure Send is disabled because          * there is currently no photo selected.          */
            $('send').disabled = true;
            $('send').textContent = 'Send';
            $('send').removeAttribute('aria-busy');
        } /*      * TRY ANOTHER PHOTO      */
        $('tryAnotherPhoto').onclick = () => {
            closeVerificationModal();
            show('upload');
        }; /*      * X button      */
        $('verificationClose').onclick = () => {
            closeVerificationModal();
        }; /*      * Clicking outside the modal also closes it.      */
        $('verificationOverlay').addEventListener('click', e => {
            if (e.target === $('verificationOverlay')) {
                closeVerificationModal();
            }
        }); /*      * ESC closes the verification modal.      */
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                const overlay = $('verificationOverlay');
                if (overlay.classList.contains('open')) {
                    closeVerificationModal();
                }
            }
        });

        function success() {
            const n = state.completed.size;
            $('successScore').textContent = n;
            $('rankScore').textContent = n;
            $('remaining').innerHTML = missions.filter(x => !state.completed.has(x.key)).slice(0, 4).map(x =>
                `<li>${escapeHtml(x.label)}</li>`).join('') || '<li>Mission complete — brilliant work!</li>';
            $('steps').innerHTML = missions.map(x =>
                `<span class="${state.completed.has(x.key) ? 'is-on' : ''}" aria-hidden="true"></span>`
            ).join('');
            const celebrationLayer = $('celebrationLayer');
            const celebrationOverlay = $('celebrationOverlay');
            const rootStyles = getComputedStyle(document.documentElement);
            const themePrimary = rootStyles.getPropertyValue('--theme-primary').trim() || '#6f7b48';
            const themeAccent = rootStyles.getPropertyValue('--theme-accent').trim() || '#87b9e9';
            const themeBackground = rootStyles.getPropertyValue('--theme-background').trim() || '#faf8f5';
            const colors = [themePrimary, themeAccent, themeBackground, '#d7a6b3', '#f0d6a2'];
            const pieces = [];

            for (let i = 0; i < 180; i++) {
                const tone = colors[i % colors.length];
                const startX = Math.random() * 100;
                const drift = (Math.random() * 220 - 110).toFixed(0) + 'px';
                const delay = (Math.random() * 2.2).toFixed(2) + 's';
                const duration = (8 + Math.random() * 4).toFixed(2) + 's';
                pieces.push(`<i class="confetti-piece" style="--x:${startX.toFixed(2)}vw;--drift:${drift};--delay:${delay};--duration:${duration};--tone:${tone};"></i>`);
            }

            for (let i = 0; i < 42; i++) {
                const tone = colors[(i + 2) % colors.length];
                const startX = Math.random() * 100;
                const drift = (Math.random() * 160 - 80).toFixed(0) + 'px';
                const delay = (Math.random() * 2.8).toFixed(2) + 's';
                const duration = (10 + Math.random() * 5).toFixed(2) + 's';
                pieces.push(`<i class="petal-piece" style="--x:${startX.toFixed(2)}vw;--drift:${drift};--delay:${delay};--duration:${duration};--tone:${tone};"></i>`);
            }

            for (let i = 0; i < 10; i++) {
                const tone = colors[i % colors.length];
                const startX = 5 + Math.random() * 90;
                const drift = (Math.random() * 100 - 50).toFixed(0) + 'px';
                const delay = (Math.random() * 1.8).toFixed(2) + 's';
                const duration = (12 + Math.random() * 4).toFixed(2) + 's';
                pieces.push(`<span class="balloon-piece" style="--x:${startX.toFixed(2)}vw;--drift:${drift};--delay:${delay};--duration:${duration};--tone:${tone};"></span>`);
            }

            celebrationLayer.innerHTML = pieces.join('');
            setTimeout(() => {
                celebrationLayer.innerHTML = '';
            }, 15000);
            show('success');
        }
        $('next').onclick = () => {
            show('missions');
        };
        document.querySelectorAll('.toggle').forEach(x => {
            x.onclick = () => {
                $(x.dataset.target).classList.toggle('open');
            }
        });

        if (window.location.hash === '#leaderboard') {
            document.querySelector('[data-target="leaderboard"]')?.click();
        }

        function closeLightbox() {
            $('lightbox').classList.remove('open');
            $('lightbox').setAttribute('aria-hidden', 'true');
            $('lightboxContent').innerHTML = ''
        }
        $('photoGrid').addEventListener('click', e => {
            const button = e.target.closest('[data-photo]');
            if (!button) return;
            const photo = state.photos[Number(button.dataset.photo)];
            if (!photo) return;
            $('lightboxContent').innerHTML = photo.type === 'video' ?
                `<video         class="lightbox-media"         src="${photo.url}"         controls         autoplay         playsinline       ></video>` :
                `<img         class="lightbox-media"         src="${photo.url}"         alt="Enlarged capture"       >`;
            $('lightbox').classList.add('open');
            $('lightbox').setAttribute('aria-hidden', 'false');
        });
        $('lightboxClose').onclick = closeLightbox;
        $('lightbox').addEventListener('click', e => {
            if (e.target === $('lightbox')) {
                closeLightbox();
            }
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
        $('agentNo').textContent = state.token ? agentCode() : 'NEW';
        if (state.name && state.token) {
            $('guestName').value = state.name;
            setAgentDetails();
            show('missions');
            refresh();
        }
    </script>

</body>

</html>
