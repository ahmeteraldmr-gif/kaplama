@extends('admin.layouts.app')

@section('title', 'Genel Bakış')
@section('page_title', 'Genel Bakış')

@section('content')
    <div class="adm-stats">
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['catalog_items'] }}</div>
            <div class="adm-stat-lbl">Dijital Katalog Bölümü</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['coatings'] }}</div>
            <div class="adm-stat-lbl">Kaplama Çeşidi</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['sectors'] }}</div>
            <div class="adm-stat-lbl">Sektör Uygulaması</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['gallery'] }}</div>
            <div class="adm-stat-lbl">Galeri Görseli</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['services'] }}</div>
            <div class="adm-stat-lbl">Hizmet</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['projects'] }}</div>
            <div class="adm-stat-lbl">Proje / Referans</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['unread_messages'] }}</div>
            <div class="adm-stat-lbl">Yeni Teklif / Mesaj ({{ $stats['total_messages'] }})</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-val">{{ $stats['users'] }}</div>
            <div class="adm-stat-lbl">Kayıtlı Kullanıcı</div>
        </div>
    </div>

    <div class="adm-card">
        <h2 class="adm-card-title">Hızlı Yönetim İşlemleri</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            <a href="{{ route('admin.catalog.index') }}" class="adm-btn adm-btn-accent">Dijital Katalog Yönetimi</a>
            <a href="{{ route('admin.coatings.index') }}" class="adm-btn">Kaplama Çeşitleri</a>
            <a href="{{ route('admin.sectors.index') }}" class="adm-btn">Sektörler</a>
            <a href="{{ route('admin.settings.edit') }}" class="adm-btn adm-btn-outline">Site, Hakkımızda, İletişim &amp; SEO</a>
            <a href="{{ route('admin.design.edit') }}" class="adm-btn adm-btn-outline">Renk &amp; Tema Ayarları</a>
            <a href="{{ route('admin.gallery.index') }}" class="adm-btn adm-btn-outline">Galeriye Görsel Yükle</a>
            <a href="{{ route('admin.messages.index') }}" class="adm-btn adm-btn-outline">Teklif &amp; Mesajlar</a>
            <a href="{{ route('admin.users.index') }}" class="adm-btn adm-btn-outline">Kullanıcılar</a>
        </div>
    </div>

    <div class="adm-card">
        <h2 class="adm-card-title">Son Gelen Teklif ve İletişim Mesajları</h2>
        @if ($recentMessages->isNotEmpty())
            <div style="overflow-x: auto;">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Gönderen</th>
                            <th>E-Posta</th>
                            <th>Konu / Hizmet</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentMessages as $msg)
                            <tr>
                                <td><strong>{{ $msg->name }}</strong></td>
                                <td>{{ $msg->email }}</td>
                                <td>{{ $msg->subject ?: ($msg->coating_interest ?: '—') }}</td>
                                <td>
                                    <span class="adm-badge {{ $msg->is_read ? '' : 'adm-badge-green' }}">
                                        {{ $msg->is_read ? 'Okundu' : 'Yeni' }}
                                    </span>
                                </td>
                                <td>{{ $msg->created_at?->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="margin: 0; color: var(--adm-muted);">Henüz iletişim mesajı veya teklif başvurusu bulunmuyor.</p>
        @endif
    </div>
@endsection
