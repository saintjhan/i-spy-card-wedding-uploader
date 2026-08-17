<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Theme settings</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;1,500&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body { margin: 0; background: #f7f4f0; color: #28231f; font-family: 'DM Sans', sans-serif; }
        .wrap { max-width: 1050px; margin: auto; padding: 55px 22px; }
        h1 { font: 500 48px/1 'Playfair Display', serif; margin: 10px 0; }
        .muted { color: #8c837b; }
        .top { display: flex; justify-content: space-between; gap: 28px; align-items: flex-start; margin-bottom: 34px; }
        .actions { display: flex; align-items: center; gap: 9px; flex: none; }
        .button, .admin-back { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; border: 1px solid #ddd4cc; background: white; color: #28231f; padding: 11px 18px; border-radius: 999px; cursor: pointer; text-decoration: none; white-space: nowrap; font-family: 'DM Sans', sans-serif; }
        .button:hover, .admin-back:hover { border-color: #8c837b; }
        .theme-panel { background: white; border: 1px solid #ece5db; border-radius: 18px; padding: 26px 28px; }
        .theme-panel h2 { font: 500 22px/1 'Playfair Display', serif; margin: 0 0 4px; }
        .theme-panel .muted { margin-bottom: 18px; }
        .theme-saved-note { display: inline-block; margin-left: 12px; color: #5b7a4f; font-size: 14px; }
        .preset-row { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 22px; }
        .preset-swatch { display: inline-flex; align-items: center; gap: 8px; border: 1px solid #ddd4cc; border-radius: 999px; padding: 7px 14px 7px 7px; background: white; cursor: pointer; font: 13px 'DM Sans', sans-serif; color: #28231f; }
        .preset-swatch .dots { display: flex; }
        .preset-swatch .dots span { width: 16px; height: 16px; border-radius: 50%; border: 1px solid rgba(0, 0, 0, .08); margin-left: -6px; }
        .preset-swatch .dots span:first-child { margin-left: 0; }
        .theme-fields { display: flex; flex-wrap: wrap; gap: 22px; align-items: flex-end; }
        .theme-field label { display: block; font-size: 13px; color: #8c837b; margin-bottom: 6px; }
        .theme-field input[type="color"] { width: 54px; height: 40px; padding: 0; border: 1px solid #ddd4cc; border-radius: 10px; cursor: pointer; background: none; }
        .theme-field input[type="text"] { border: 1px solid #ddd4cc; border-radius: 10px; padding: 9px 12px; font-family: 'DM Sans', sans-serif; min-width: 180px; }
        .theme-preview { display: flex; align-items: center; gap: 10px; margin-left: auto; }
        .theme-preview-swatch { width: 48px; height: 48px; border-radius: 12px; border: 1px solid rgba(0, 0, 0, .08); }
        @media(max-width:600px) { .wrap { padding: 36px 22px; } .top { display: block; } .actions { margin-top: 25px; width: 100%; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); } .actions .button { width: 100%; } h1 { font-size: 50px; } .theme-fields { gap: 16px; } .theme-preview { margin-left: 0; width: 100%; } }
    </style>
</head>
<body>
<main class="wrap">
    <div class="top">
        <div>
            <div class="muted">PRIVATE GALLERY</div>
            <h1>Your <i>theme</i></h1>
            <p class="muted">Choose the guest page palette, then save it for the album.</p>
        </div>
        <div class="actions">
            <a class="button" href="{{ route('admin.album') }}">Back to album</a>
            <a class="button" href="/">Guest page</a>
        </div>
    </div>

    <section class="theme-panel">
        <h2>Theme</h2>
        <p class="muted">
            Sets the color palette on the guest page. Pick a preset or fine-tune the colors, then save.
            @if (session('theme_saved'))
                <span class="theme-saved-note">✓ Saved. The guest page will use it on next load.</span>
            @endif
        </p>

        <div class="preset-row">
            @foreach ($themePresets as $presetName => $preset)
                <button type="button" class="preset-swatch" data-primary="{{ $preset['primary'] }}" data-accent="{{ $preset['accent'] }}" data-background="{{ $preset['background'] }}" data-name="{{ $presetName }}">
                    <span class="dots">
                        <span style="background:{{ $preset['primary'] }}"></span>
                        <span style="background:{{ $preset['accent'] }}"></span>
                        <span style="background:{{ $preset['background'] }}"></span>
                    </span>
                    {{ $presetName }}
                </button>
            @endforeach
        </div>

        <form method="post" action="{{ route('admin.theme.update') }}" id="themeForm">
            @csrf
            <div class="theme-fields">
                <div class="theme-field">
                    <label for="themePrimary">Primary</label>
                    <input type="color" id="themePrimary" name="theme_primary" value="{{ $currentTheme['primary'] }}">
                </div>
                <div class="theme-field">
                    <label for="themeAccent">Accent</label>
                    <input type="color" id="themeAccent" name="theme_accent" value="{{ $currentTheme['accent'] }}">
                </div>
                <div class="theme-field">
                    <label for="themeBackground">Background</label>
                    <input type="color" id="themeBackground" name="theme_background" value="{{ $currentTheme['background'] }}">
                </div>
                <div class="theme-field">
                    <label for="themeName">Label (optional)</label>
                    <input type="text" id="themeName" name="theme_name" maxlength="60" placeholder="e.g. Sara &amp; John — sage" value="{{ $currentTheme['name'] }}">
                </div>
                <button class="button" type="submit">Save theme</button>
                <div class="theme-preview">
                    <span class="theme-preview-swatch" id="previewPrimary" style="background:{{ $currentTheme['primary'] }}"></span>
                    <span class="theme-preview-swatch" id="previewAccent" style="background:{{ $currentTheme['accent'] }}"></span>
                    <span class="theme-preview-swatch" id="previewBackground" style="background:{{ $currentTheme['background'] }}"></span>
                </div>
            </div>
        </form>
    </section>
</main>
<script>
    const primaryInput = document.getElementById('themePrimary');
    const accentInput = document.getElementById('themeAccent');
    const backgroundInput = document.getElementById('themeBackground');
    const nameInput = document.getElementById('themeName');
    const previewPrimary = document.getElementById('previewPrimary');
    const previewAccent = document.getElementById('previewAccent');
    const previewBackground = document.getElementById('previewBackground');
    const syncPreview = () => {
        previewPrimary.style.background = primaryInput.value;
        previewAccent.style.background = accentInput.value;
        previewBackground.style.background = backgroundInput.value;
    };
    [primaryInput, accentInput, backgroundInput].forEach(input => input.addEventListener('input', syncPreview));
    document.querySelectorAll('.preset-swatch').forEach(btn => {
        btn.addEventListener('click', () => {
            primaryInput.value = btn.dataset.primary;
            accentInput.value = btn.dataset.accent;
            backgroundInput.value = btn.dataset.background;
            if (!nameInput.value) nameInput.value = btn.dataset.name;
            syncPreview();
        });
    });
</script>
</body>
</html>
