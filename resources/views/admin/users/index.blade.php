@extends('admin.layouts.app')

@section('title', 'Kullanıcı ve Admin Yönetimi')
@section('page_title', 'Kullanıcı ve Admin Yönetimi')

@section('content')
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px;">
        <p style="margin: 0; color: var(--adm-muted);">Yönetim paneline erişim yetkisi olan yönetici ve kullanıcı hesaplarını yönetin.</p>
        <a href="{{ route('admin.users.create') }}" class="adm-btn adm-btn-accent">+ Yeni Kullanıcı Ekle</a>
    </div>

    <div class="adm-card">
        <div style="overflow-x: auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Ad Soyad</th>
                        <th>E-Posta</th>
                        <th>Rol</th>
                        <th>Kayıt Tarihi</th>
                        <th style="text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $usr)
                        <tr>
                            <td>
                                <strong>{{ $usr->name }}</strong>
                                @if ($usr->id === auth()->id())
                                    <span class="adm-badge" style="margin-left: 6px;">Aktif Oturum</span>
                                @endif
                            </td>
                            <td>{{ $usr->email }}</td>
                            <td>
                                <span class="adm-badge {{ $usr->is_admin ? 'adm-badge-green' : '' }}">
                                    {{ $usr->is_admin ? 'Yönetici (Admin)' : 'Standart Kullanıcı' }}
                                </span>
                            </td>
                            <td>{{ $usr->created_at?->format('d.m.Y') }}</td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="{{ route('admin.users.edit', $usr) }}" class="adm-btn adm-btn-outline adm-btn-sm">Düzenle</a>
                                    @if ($usr->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $usr) }}" method="POST" onsubmit="return confirm('Bu kullanıcı hesabını kalıcı olarak silmek istediğinize emin misiniz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Sil</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
