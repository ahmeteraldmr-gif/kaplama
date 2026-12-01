<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yönetici Girişi — DAS KAPLAMA</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body style="min-height: 100vh; display: grid; place-items: center; background: #171B20; padding: 20px;">
    <div style="width: 100%; max-width: 420px; background: #ffffff; border-radius: 14px; padding: 34px; box-shadow: 0 24px 50px rgba(0,0,0,0.42);">
        <div style="margin-bottom: 24px;">
            <div style="font-size: 0.75rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #E87532;">DAS KAPLAMA</div>
            <h1 style="margin: 4px 0 6px; font-size: 1.5rem; color: #171B20;">Yönetim Paneli Girişi</h1>
            <p style="margin: 0; color: #64748b; font-size: 0.9rem;">Site içeriklerini, kataloğu ve ayarları yönetmek için giriş yapın.</p>
        </div>

        @if ($errors->any())
            <div class="adm-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST">
            @csrf
            <div class="adm-field">
                <label for="email" class="adm-label">E-Posta</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="adm-input" required autofocus>
            </div>

            <div class="adm-field">
                <label for="password" class="adm-label">Şifre</label>
                <input id="password" name="password" type="password" class="adm-input" required>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; font-size: 0.88rem; flex-wrap: wrap; gap: 8px;">
                <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                    <input type="checkbox" name="remember" value="1"> Beni hatırla
                </label>
                <a href="{{ route('home') }}" style="color: #64748b;">Siteye dön</a>
            </div>

            <button type="submit" class="adm-btn adm-btn-accent" style="width: 100%;">Giriş Yap</button>
        </form>
    </div>
</body>
</html>
