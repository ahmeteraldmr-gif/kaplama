<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hata') — DAS KAPLAMA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}">
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; background: #F3F5F7; color: #173B63; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .err-card { background: #FFFFFF; border: 1px solid #D7E2EC; border-radius: 10px; max-width: 520px; width: 100%; padding: 40px 36px; text-align: center; box-shadow: 0 12px 32px rgba(23,59,99,0.08); }
        .err-code { font-size: 56px; font-weight: 800; line-height: 1; color: #28618F; margin: 0 0 12px; letter-spacing: -0.02em; }
        .err-title { font-size: 22px; font-weight: 700; margin: 0 0 10px; color: #173B63; }
        .err-desc { font-size: 15px; line-height: 1.6; color: #4B5D70; margin: 0 0 28px; }
        .err-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .err-btn { display: inline-block; padding: 11px 22px; border-radius: 6px; font-size: 14px; font-weight: 600; text-decoration: none; transition: opacity 0.2s; }
        .err-btn-primary { background: #173B63; color: #FFFFFF; }
        .err-btn-outline { border: 1px solid #C5D4E2; color: #173B63; background: #FFFFFF; }
        .err-btn:hover { opacity: 0.9; }
    </style>
</head>
<body>
    <main class="err-card">
        <p class="err-code">@yield('code')</p>
        <h1 class="err-title">@yield('heading')</h1>
        <p class="err-desc">@yield('message')</p>
        <div class="err-actions">
            <a href="{{ url('/') }}" class="err-btn err-btn-primary">Ana Sayfaya Dön</a>
            <a href="{{ url('/iletisim') }}" class="err-btn err-btn-outline">İletişime Geç</a>
        </div>
    </main>
</body>
</html>
