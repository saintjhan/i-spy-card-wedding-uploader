<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/favicon/apple-touch-icon.png') }}">
    <title>Theme settings</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;1,500&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-primary: {{ $currentTheme['primary'] }};
            --admin-accent: {{ $currentTheme['accent'] }};
            --admin-background: {{ $currentTheme['background'] }};
        }
    </style>
    <style>
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body { margin: 0; background: color-mix(in srgb, var(--admin-background) 88%, var(--admin-primary) 12%); color: color-mix(in srgb, var(--admin-primary) 78%, #28231f); font-family: 'DM Sans', sans-serif; }
        .wrap { max-width: 1050px; margin: auto; padding: 55px 22px 90px; }
        h1 { font: 500 48px/1 'Playfair Display', serif; margin: 10px 0; }
        .muted { color: #8c837b; }
        .top { display: flex; justify-content: space-between; gap: 28px; align-items: flex-start; margin-bottom: 34px; }
        .actions { display: flex; align-items: center; gap: 9px; flex: none; }
        .button, .admin-back { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; border: 1px solid color-mix(in srgb, var(--admin-primary) 24%, transparent); background: color-mix(in srgb, var(--admin-background) 82%, white); color: color-mix(in srgb, var(--admin-primary) 82%, #28231f); padding: 11px 18px; border-radius: 999px; cursor: pointer; text-decoration: none; white-space: nowrap; font-family: 'DM Sans', sans-serif; }
        .button:hover, .admin-back:hover { border-color: var(--admin-accent); }
        .theme-panel { background: color-mix(in srgb, var(--admin-background) 72%, white); border: 1px solid color-mix(in srgb, var(--admin-primary) 20%, transparent); border-radius: 18px; padding: 30px; box-shadow: 0 14px 35px color-mix(in srgb, var(--admin-primary) 10%, transparent); }
        .theme-panel-header { display: flex; justify-content: space-between; gap: 24px; align-items: flex-start; padding-bottom: 24px; border-bottom: 1px solid #eee8e2; }
        .theme-panel h2 { font: 500 26px/1 'Playfair Display', serif; margin: 0 0 8px; }
        .theme-panel .muted { margin: 0; line-height: 1.6; }
        .theme-saved-note { display: block; margin-top: 12px; color: #5b7a4f; font-size: 14px; }
        .theme-section { padding: 24px 0; border-bottom: 1px solid #eee8e2; }
        .theme-section:last-child { border-bottom: 0; padding-bottom: 0; }
        .theme-section h3 { margin: 0 0 5px; font-size: 14px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .theme-section > .muted { font-size: 13px; margin-bottom: 16px; }
        .preset-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .preset-swatch { display: flex; align-items: center; gap: 10px; min-height: 54px; border: 1px solid #ddd4cc; border-radius: 12px; padding: 9px 12px; background: white; cursor: pointer; font: 13px 'DM Sans', sans-serif; color: #28231f; text-align: left; transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease; }
        .preset-swatch:hover { border-color: #8c837b; box-shadow: 0 7px 16px rgba(54, 43, 36, .08); transform: translateY(-1px); }
        .preset-swatch .dots { display: flex; }
        .preset-swatch .dots span { width: 16px; height: 16px; border-radius: 50%; border: 1px solid rgba(0, 0, 0, .08); margin-left: -6px; }
        .preset-swatch .dots span:first-child { margin-left: 0; }
        .theme-fields { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .theme-field label { display: block; font-size: 13px; color: #8c837b; margin-bottom: 7px; }
        .theme-field input[type="color"] { width: 100%; height: 52px; padding: 4px; border: 1px solid #ddd4cc; border-radius: 10px; cursor: pointer; background: none; }
        .theme-field input[type="text"] { width: 100%; border: 1px solid #ddd4cc; border-radius: 10px; padding: 14px 12px; font-family: 'DM Sans', sans-serif; }
        .theme-field-name { grid-column: span 2; }
        .theme-actions { grid-column: 1 / -1; display: flex; flex-direction: column; align-items: center; gap: 12px; justify-self: center; width: min(280px, 100%); margin: 8px auto 0; }
        .theme-save { width: 50%; border-color: var(--admin-primary); background: var(--admin-primary); color: var(--admin-background); }
        .theme-save:hover { border-color: var(--admin-accent); background: color-mix(in srgb, var(--admin-primary) 82%, var(--admin-accent)); }
        .theme-preview { display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; padding: 10px; border-radius: 12px; background: #f7f4f0; }
        .theme-preview-label { font-size: 13px; color: #6f6761; text-align: center; }
        .theme-preview-swatch { width: 54px; height: 42px; border-radius: 10px; border: 1px solid rgba(0, 0, 0, .08); }
        @media(max-width:700px) { .wrap { padding: 36px 22px 70px; } .top { display: block; } .actions { margin-top: 25px; width: 100%; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); } .actions .button { width: 100%; } h1 { font-size: 50px; } .theme-panel { padding: 24px 20px; } .theme-panel-header { display: block; } .preset-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } .theme-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; } .theme-field-name { grid-column: span 2; } .theme-actions { grid-column: 1 / -1; width: 100%; } }
        @media(max-width:430px) { .preset-row, .theme-fields { grid-template-columns: 1fr 1fr; } .theme-field-name { grid-column: auto; } .theme-preview { flex-wrap: wrap; } .theme-preview-label { width: 100%; } }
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
        <div class="theme-panel-header">
            <div>
                <h2>Guest page palette</h2>
                <p class="muted">Choose a starting preset or fine-tune each color. Changes apply to the guest page after saving.</p>
            </div>
            <div>
            @if (session('theme_saved'))
                <span class="theme-saved-note">✓ Saved. The guest page will use it on next load.</span>
            @endif
            </div>
        </div>

        <div class="theme-section">
            <h3>Presets</h3>
            <p class="muted">Select a coordinated palette to populate the controls below.</p>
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
        </div>

        <form method="post" action="{{ route('admin.theme.update') }}" id="themeForm">
            @csrf
            <div class="theme-section">
                <h3>Customize colors</h3>
                <p class="muted">Use the color controls to match your wedding materials.</p>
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
                <div class="theme-field theme-field-name">
                    <label for="themeName">Label (optional)</label>
                    <input type="text" id="themeName" name="theme_name" maxlength="60" placeholder="e.g. Sara &amp; John — sage" value="{{ $currentTheme['name'] }}">
                </div>
                <div class="theme-actions">
                    <div class="theme-preview">
                        <span class="theme-preview-label">Current palette</span>
                        <span class="theme-preview-swatch" id="previewPrimary" style="background:{{ $currentTheme['primary'] }}"></span>
                        <span class="theme-preview-swatch" id="previewAccent" style="background:{{ $currentTheme['accent'] }}"></span>
                        <span class="theme-preview-swatch" id="previewBackground" style="background:{{ $currentTheme['background'] }}"></span>
                    </div>
                    <button class="button theme-save" type="submit">Save theme</button>
                </div>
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
