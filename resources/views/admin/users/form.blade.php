@extends('admin.layouts.app')

@section('title', $user->exists ? 'Kullanıcı Düzenle' : 'Yeni Kullanıcı')
@section('page_title', $user->exists ? 'Kullanıcı Düzenle' : 'Yeni Kullanıcı Ekle')

@section('content')
    <div style="margin-bottom: 18px;">
        <a href="{{ route('admin.users.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">← Kullanıcı Listesine Dön</a>
    </div>

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="adm-card">
            <h2 class="adm-card-title">Hesap Bilgileri</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="name" class="adm-label">Ad Soyad *</label>
                    <input id="name" name="name" type="text" class="adm-input" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="adm-field">
                    <label for="email" class="adm-label">E-Posta Adresi *</label>
                    <input id="email" name="email" type="email" class="adm-input" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="adm-field">
                    <label for="password" class="adm-label">{{ $user->exists ? 'Yeni Şifre (Değiştirmek istemiyorsanız boş bırakın)' : 'Şifre (En az 8 karakter) *' }}</label>
                    <input id="password" name="password" type="password" class="adm-input" {{ $user->exists ? '' : 'required' }}>
                </div>
                <div class="adm-field">
                    <label for="password_confirmation" class="adm-label">Şifre Tekrar</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="adm-input" {{ $user->exists ? '' : 'required' }}>
                </div>
            </div>

            <label style="display: inline-flex; align-items: center; gap: 8px; margin-top: 8px; font-weight: 500;">
                <input type="checkbox" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                Yönetici (Admin) Yetkisi Ver
            </label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('admin.users.index') }}" class="adm-btn adm-btn-outline">İptal</a>
            <button type="submit" class="adm-btn adm-btn-accent">{{ $user->exists ? 'Kullanıcıyı Güncelle' : 'Kullanıcı Oluştur' }}</button>
        </div>
    </form>
@endsection
